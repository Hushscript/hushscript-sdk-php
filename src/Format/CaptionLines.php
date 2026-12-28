<?php

declare(strict_types=1);

namespace Hushscript\Format;

/**
 * Line breaking for captions, including scripts written without spaces between words (Chinese,
 * Japanese, Thai, Lao, Khmer, Burmese, Tibetan). A port of the app's `captionLines.ts` (spec 6.2):
 * a fixed rule table instead of ICU, whose data differs per runtime. Change every copy together.
 *
 * The character rules are one regular expression and the word lists are searched with `strpos`, so that
 * PHP code runs per break and per listed word, not per character.
 */
final class CaptionLines
{
    private const HAN = '\x{3005}-\x{3007}\x{3400}-\x{4DBF}\x{4E00}-\x{9FFF}\x{F900}-\x{FAFF}\x{20000}-\x{3FFFF}';

    private const HIRAGANA = '\x{3041}-\x{309F}';

    private const KATAKANA = '\x{30A0}-\x{30FF}\x{31F0}-\x{31FF}\x{FF66}-\x{FF9F}';

    private const CJK = self::HAN.self::HIRAGANA.self::KATAKANA;

    private const CJK_MARKS = '\x{3000}-\x{3004}\x{3008}-\x{303F}\x{FF01}-\x{FF65}';

    /** Drawn two columns wide: Han, kana, CJK punctuation, fullwidth forms and Hangul. */
    private const WIDE = '\x{1100}-\x{11FF}\x{3000}-\x{30FF}\x{3130}-\x{318F}\x{31F0}-\x{31FF}\x{3400}-\x{4DBF}\x{4E00}-\x{9FFF}\x{AC00}-\x{D7A3}\x{F900}-\x{FAFF}\x{FF01}-\x{FF60}\x{20000}-\x{3FFFF}';

    /** Vowels, tone marks and joiners drawn above, below or inside their base character. */
    private const ZERO_WIDTH = '\x{300}-\x{36F}\x{E31}\x{E34}-\x{E3A}\x{E47}-\x{E4E}\x{EB1}\x{EB4}-\x{EBC}'
        .'\x{EC8}-\x{ECE}\x{F71}-\x{F7E}\x{F80}-\x{F84}\x{F90}-\x{FBC}\x{102D}-\x{1030}\x{1032}-\x{1037}'
        .'\x{1039}-\x{103A}\x{103D}-\x{103E}\x{17B4}-\x{17B5}\x{17B7}-\x{17BD}\x{17C6}\x{17C9}-\x{17D3}'
        .'\x{17DD}\x{200B}-\x{200D}\x{3099}-\x{309A}\x{FE00}-\x{FE0F}\x{E0100}-\x{E01EF}';

    private const ATTACHED = '\x{300}-\x{36F}\x{200B}\x{200D}\x{3099}\x{309A}\x{FE00}-\x{FE0F}\x{E0100}-\x{E01EF}';

    private const THAI = '\x{E00}-\x{E7F}';

    private const LAO = '\x{E80}-\x{EFF}';

    private const KHMER = '\x{1780}-\x{17FF}';

    private const BURMESE = '\x{1000}-\x{109F}';

    private const TIBETAN = '\x{F00}-\x{FFF}';

    private const UNSPACED = self::THAI.self::LAO.self::KHMER.self::BURMESE.self::TIBETAN;

    /** Digits of the scripts written without spaces: a number stays whole. */
    private const DIGITS = '\x{E50}-\x{E59}\x{ED0}-\x{ED9}\x{F20}-\x{F29}\x{1040}-\x{1049}\x{17E0}-\x{17E9}';

    private const NO_LINE_START = '、。，．,.！？!?：；:;」』）】〕〉》”’)]}…‥・ー〜～々ゝゞヽヾぁぃぅぇぉっゃゅょゎァィゥェォッャュョヮヵヶ％%‰℃゛゜ｰﾞﾟｧｨｩｪｫｬｭｮｯ၊။།༎"\'';

    private const NO_LINE_END = '「『（【〔〈《“‘([{¥￥$"\'';

    private const CLAUSE_END = '、。，．！？；：,.!?;:…」』）】〕〉》၊။།༎';

    /**
     * Connecting words a line should start with (BEFORE) or end with (AFTER). The Lao, Khmer and Burmese
     * lists are the words that improved breaks most against ICU word boundaries on public text.
     */
    private const ZH_BEFORE = '和與与及或但而在從从對对把被將将讓让為为因如若並并也都就才是有會会可不';

    private const ZH_AFTER = '的了';

    private const TH_BEFORE = 'ที่ และ หรือ แต่ เพื่อ เพราะ ซึ่ง โดย จาก กับ ของ ใน เมื่อ ให้ ได้ ไม่ จะ ว่า เป็น คือ แล้ว ก็ จึง ถ้า หาก ด้วย สำหรับ ระหว่าง ตาม ถึง ต้อง สามารถ กำลัง ยัง เรา คุณ เขา ผม ฉัน นี้ นั้น ทุก';

    private const TH_AFTER = 'ครับ ค่ะ คะ นะ แล้ว';

    /** Words to keep whole, some of which hold a connecting one. */
    private const TH_KEEP = 'ระหว่าง เท่านั้น ดังนั้น ทั้งนั้น ที่สุด ที่อยู่ อย่างไร อะไร เมื่อไร ทำให้ กำหนด กำกับ สำรอง สำเร็จ สำคัญ จำกัด จำนวน จำเป็น ต้องการ ตำแหน่ง ดำเนิน คำสั่ง ว่าง ในขณะ ตัวอย่าง ความ การ';

    private const LO_BEFORE = 'ຂອງ ບໍ່ ແລະ ຜູ້ ປີ ໄດ້ ຖືກ ລາວ ໂດຍ ໄທ ນ້ຳ ຢູ່ ເຮົາ ວັນທີ ປະກວດ ທ່ານ ແມ່ນ ອັນ ໃຊ້ ເພື່ອ ພາສາ ທັງ ອີກ ເວລາ ພຣະ ປະເທດ ແລ້ວ ຊາວ ມະຫາ ດ້ານ ເມື່ອ ຈັດ ຕອນ ຕິດ ແຫ່ງ ຜ່ານ ທີ່ມີ ຕຳແໜ່ງ ໄດ້ຮັບ ຕ່າງໆ';

    private const LO_AFTER = 'ໃນ ຂອງ ແລະ ເປັນ ລາວ ໃຫ້ ປະເທດ ແມ່ນ ເມືອງ ມັນ ເຊິ່ງ ກັບ ພະເຈົ້າ ຕາມ ຖືກ ທ່ານ ໄປ ເມື່ອ ໄດ້ຮັບ ຄອງ ໃຊ້ ງານ ນ້ຳ ເຮົາ ເພື່ອ ສາມາດ ໜຶ່ງ ນັ້ນ ທີ່ມີ ຢູ່ໃນ ແຂວງ ເຂດ ຂ້າພະເຈົ້າ ຮຽນ ແບບ ຈັງຫວັດ ຈາກ ນີ້ ປະກວດ ເວລາ ສຽງ ເວົ້າ ເຮັດໃຫ້ ສົມເດັດ ອານາຈັກ ທີ່ສຸດ ສອງ ລະດັບ ຂ້ອຍ ຈຶ່ງ ໂລກ ໄທ ແລ້ວ ພວກເຂົາ';

    private const LO_KEEP = 'ຂອງ ການ ເມືອງ ປະເທດ ຈາກ ທາງ ໂດຍ ລາວ ຄອງ ບໍ່ໄດ້ ດ້ວຍ ພວກ ຕາເວັນອອກ ແມ່ນ ຫວຽດນາມ ສ່ວນ ປະກວດ ຕັ້ງ ນັ້ນ ຕ້ອງ ນະຄອນ ການປົກຄອງ ຫຼາຍ ລະຫວ່າງ ແຂວງ ຫຼວງ ຖືກ ຂຶ້ນ ສາມາດ ເຂດ ຕາມ ປະກອບ ສອງ ຢ່າງ ພວກເຂົາ ສະແດງ ທີ່ສຸດ ເຊິ່ງ ນະຄອນຫຼວງ ເສດຖະກິດ ກ່ອນ ຈັງຫວັດ ເພື່ອ ໜຶ່ງ ກອງ ການສຶກສາ ທ່ານ ຂ້າພະເຈົ້າ ຈຳນວນ ມະຫາວິທະຍາໄລ ສ້າງ ທາງການ ທີ່ຢູ່ ເຖິງ ເມື່ອ ຕ່າງປະເທດ ລວມ ຕອນ ເປັນການ ສຶກສາ ນ້ອຍ ໂຮງຮຽນ ບາງ ເດືອນ ໂລກ ພະເຈົ້າ ງານ ເຖິງແມ່ນວ່າ ແລ້ວ ສາທາລະນະລັດ ຊາດ ຂ້ອຍ ນອກຈາກນີ້ ປະກອບດ້ວຍ ບາງກອກ ເປັນຕົ້ນ ລັດຖະບານ ແບບ ຊີວິດ ການເມືອງ ເຄື່ອງ ປັດຈຸບັນ ທ່ອງທ່ຽວ ມະຫາ ວັນທີ ໃນຂະນະທີ່ ເກີດ ທາງທິດ ຮຽນ ປະຫວັດສາດ ສິ່ງ ເນື່ອງຈາກ ຮອບ ປະຊາຊົນ ແຫ່ງ ໃຫຍ່ ປະມານ ທິດຕາເວັນອອກ ນາງ ຕ້ອງການ ຍີ່ປຸ່ນ ພາສາ ຂະຫຍາຍ ມີການ ດັ່ງກ່າວ ພັດທະນາ ຕົ້ນ ທີ່ມີ ພາກ ອານາຈັກ ພື້ນທີ່ ເຊັ່ນ ພຣະ ສຸດທ້າຍ ນີ້ແມ່ນ ຜະລິດ ຕິດ ປະຊາທິປະໄຕ ເລື່ອງ ເຂົ້າຮ່ວມ ສູງສຸດ ເຢຍລະມັນ ຊາວ ອີກ ສົງຄາມ ອອກຈາກ ໃຫ້ເປັນ ໄດ້ຮັບ ເວລາ ອັງກິດ ກະຊວງ ຫຼັງຈາກ ທຸກ ຄິດ ຮອງ ບໍລິເວນ ອື່ນ ບ່ອນ ກອງທັບ ທຳອິດ ສູງ ບ້ານ ຕັ້ງແຕ່ ກ່ຽວກັບ ຄັ້ງ ຄວາມຄິດ ຫຼັງຈາກນັ້ນ';

    private const KM_BEFORE = 'បាន របស់ នៃ ដែល អ្នក យើង ត្រូវ ប្រទេស គឺ មិន ធ្វើ អាច កម្ពុជា ពួកគេ វៀតណាម និយាយ សម្រាប់ ដែរ ជាមួយ គាត់ ដ៏ ចង់ ឱ្យ គឺជា និង ថៃ តំបន់ ទាំងអស់ ដើម្បី គិត ថ្ងៃទី នូវ ផ្សេង ទទួល មនុស្ស សរសេរ កំពុង ភាសា ម្ចាស់ បង្ហាញ ជនជាតិ ប្តូរ ឡាវ ខ្លាំង គួរ ផ្តល់ ក្លាយជា អំពី ខាងត្បូង';

    private const KM_AFTER = 'បាន ដែល និង ខ្ញុំ យើង នេះ ហើយ នៃ របស់ ប្រទេស នៅក្នុង នឹង គាត់ អាច គេ គឺជា ត្រូវ នោះ ពួកគេ អោយ បង្កើត សម្រាប់ ប៉ុន្តែ នៅពេល ដ៏ និយាយ ទីក្រុង ដើម្បី ដល់ វៀតណាម ឱ្យ ទៀត ផ្នែក ព្រះអង្គ នូវ ប្រសិនបើ តំបន់ នាង ឲ្យ បំផុត គ្រប់គ្រង ចាប់ផ្តើម ប្រជាជន ក្លាយជា បន្ទាប់ពី ផ្តល់ សិក្សា ខេត្ត ផង រដ្ឋាភិបាល ដឹង';

    private const KM_KEEP = 'បាន របស់ ការ ដែល មាន និង ក្នុង ប្រទេស ហើយ មួយ អ្នក ត្រូវ យើង នៅក្នុង នឹង ដោយ វៀតណាម ពួកគេ កម្ពុជា មិន ជាមួយ ចំនួន អាច របស់ខ្ញុំ និយាយ ភាព សម្រាប់ ទទួល ទាំងអស់ បង្កើត លោក គាត់ ជនជាតិ នៅពេល មនុស្ស រដ្ឋាភិបាល បន្ទាប់មក គឺជា ឡើង សរសេរ ប្រជាជន តំបន់ ប្រសិនបើ ទៀត មិនបាន ដល់ បន្ទាប់ពី ត្រូវការ ជាមួយនឹង ចាប់ផ្តើម ភាគ ទីក្រុង គ្រប់គ្រង ក៏បាន ពិភពលោក ទំនាក់ទំនង កន្លែង បំផុត លេខ ត្រូវតែ ខាងជើង មួយចំនួន ខាងត្បូង ជាច្រើន ព្រះអង្គ ដើម្បី រហូតដល់ យ៉ាង តាម កម្មវិធី ដូចជា ត្រឹមត្រូវ កំពុង ដំបូង ខ្លួន ផ្សេងទៀត អោយ សហរដ្ឋអាមេរិក បង្ហាញ បូក ដំណើរការ បានទេ មានការ ប៉ុន្តែ ដែលគេ រយៈពេល ដោយសារ ប្រហែល ក្រុម នយោបាយ ការគ្រប់គ្រង ជាង កងទ័ព ភាគច្រើន វិទ្យាល័យ អាមេរិក បច្ចុប្បន្ន ដូចនេះ អន្តរជាតិ ក្នុងចំណោម ធ្វើការ ក្លាយជា បារាំង ដូច្នេះ កណ្តាល ដែរ ចង់ មានន័យថា ចូលរួម ប្រហែលជា ដឹង ខ្លួនឯង ភូមិ ក៏អាច ឃើញ ខ្មែរ គិត មុន សតវត្ស ជីវិត ចិន គ្រាន់តែ អារម្មណ៍ ឥឡូវ ផ្សេង មើល មិនមែន សំខាន់ បន្ត នាង អញ្ចឹង រឿង ខេត្ត សំរាប់ ដដែល ខាងកើត ទាំងនេះ បញ្ចូល ខ្មែរក្រហម ការសិក្សា ក្រោយមក ផ្លូវការ ជនជាតិភាគតិច ក្នុងរយៈពេល អង់គ្លេស';

    private const MY_BEFORE = 'တယ် ကို တဲ့ ပါ တာ တို့ တွေ မယ် ဟာ ခဲ့ လို့ ပြီး ပဲ ရဲ့ ဘူး နိုင် ဖို့ တစ် နဲ့ ဒါ ထဲ ပေါ့ လိုက် သွား လည်း ကတော့ သူ အတွက် ရအောင် နေရာ';

    private const MY_AFTER = 'ပါ တွေ တာ ခဲ့ ရှိ ဆို ကို ကျွန်တော် တို့ မှာ လို့ လာ ပြီး တဲ့ ပြော သွား နဲ့ တယ် မှု ထား ကျွန်မ ခု ထဲ ချင် အဲဒီ နိုင် တော့ ခင်ဗျား များ ခြင်း မယ် မဟုတ် သူ့ ဖို့ လောက် နေရာ ရဲ့ ပဲ ခေါ် ဘက် မြင် ပေး လဲဆို ဘူး အရာ ရှင် ဘယ်လို';

    private const MY_KEEP = 'ကျွန်တော် လိုက်ပါ ကျွန်မ ဒါနဲ့ တစ်ခုခု ဒါပေမဲ့ မဟုတ် ခင်ဗျား အဲဒီ အတွက် ပထမ နောက်ပြီး နိုင်ငံ နေရာ ကတော့ အကြောင်း အလုပ် အခု ရအောင် အရာ အချိန် နံပါတ် ဘယ်လို ကျေးဇူးတင် ပါသည် ကြည့်ပါ စရာ တကယ် တကယ်လို့ ပါဝင် ပေးလိုက် အနေ အခြေခံ အမျိုးသမီး ဘာသာစကား အခါ အားလုံး အစား အခြေအနေ အမျိုး သူမ ဆရာ စကားလုံး';

    /** The listed words of each script. */
    private const LISTS = [
        self::THAI => [self::TH_BEFORE, self::TH_AFTER, self::TH_KEEP],
        self::LAO => [self::LO_BEFORE, self::LO_AFTER, self::LO_KEEP],
        self::KHMER => [self::KM_BEFORE, self::KM_AFTER, self::KM_KEEP],
        self::BURMESE => [self::MY_BEFORE, self::MY_AFTER, self::MY_KEEP],
    ];

    /** A connecting word starts or ends at the break. */
    private const PREFER = 1;

    /** The break is inside a word to keep whole. */
    private const KEEP = 2;

    /** The break is next to a word to keep whole. */
    private const EDGE = 4;

    /** Added by {@see self::breaks()} to a grade that the words around the break may correct. */
    private const BY_WORD = 5;

    private const SPACE_GRADE = 6;

    /** Characters per line by script (Netflix timed text guides: Chinese and Korean 16, Thai 35, English 42). */
    private const LINE_CHARS = ['wide' => 16, 'stacked' => 35, 'other' => 42];

    private static ?string $breaks = null;

    /**
     * @param  list<array{text: string, grade: int, width: int, units: int}>  $pieces  text without a
     *                                                                                break in it, with the grade of the break before it
     */
    private function __construct(
        private readonly array $pieces,
        private readonly int $lineChars,
        private readonly int $lineWidth,
        private readonly int $cueChars,
    ) {
    }

    /**
     * Splits the text, spoken over `$spanMs`, into cue texts of at most two lines, breaking where the
     * script allows. Speech too slow for full cues gets shorter ones, so that a cue's share of the
     * span stays within 7000 ms, but never below half a line. A word with no break in it keeps its
     * own line, however long. Text without a word gives one empty cue.
     *
     * @return non-empty-list<string>
     */
    public static function wrap(string $text, int $spanMs): array
    {
        $words = Time::words($text);
        if ($words === []) {
            return [''];
        }
        $layout = self::layout($words, $spanMs);
        $cues = [];
        $from = 0;
        do {
            [$cues[], $from] = $layout->cue($from);
        } while ($from < count($layout->pieces));

        return $cues;
    }

    /** Joins two utterances of one speaker with a space, except between Chinese or Japanese characters. */
    public static function joinUtterances(#[\SensitiveParameter] string $first, #[\SensitiveParameter] string $second): string
    {
        $touching = mb_substr($first, -1, 1, 'UTF-8').mb_substr($second, 0, 1, 'UTF-8');

        return self::count(self::CJK.self::CJK_MARKS, $touching) === 2 ? $first.$second : $first.' '.$second;
    }

    /** @param non-empty-list<string> $words */
    private static function layout(array $words, int $spanMs): self
    {
        $script = self::scriptOf(implode('', $words));
        $lineChars = self::LINE_CHARS[$script];
        $pieces = [];
        foreach ($words as $word) {
            foreach (self::pieces($word) as [$text, $grade]) {
                $pieces[] = ['text' => $text, 'grade' => $grade, 'width' => self::width($text, $script), 'units' => Time::length($text)];
            }
        }
        $total = Time::length(implode(' ', $words));

        return new self(
            $pieces,
            $lineChars,
            $script === 'wide' ? $lineChars * 2 : $lineChars,
            $spanMs > Captions::MAX_CUE_MS ? max(intdiv($lineChars + 1, 2), intdiv($total * Captions::MAX_CUE_MS, $spanMs)) : PHP_INT_MAX,
        );
    }

    /** @return array{string, int} the cue starting at `$from` and where the next one starts */
    private function cue(int $from): array
    {
        $end = $this->lineEnd($from, $this->cueChars);
        $first = $this->render($from, $end);
        if ($end === count($this->pieces)) {
            return [$first, $end];
        }
        $left = $this->cueChars - Time::length($first) - 1;
        $secondEnd = $this->lineEnd($end, $left);
        $second = $this->render($end, $secondEnd);
        $stub = $left * 2 < $this->lineChars && $secondEnd < count($this->pieces);

        return $stub || Time::length($second) > $left ? [$first, $end] : [$first."\n".$second, $secondEnd];
    }

    private function render(int $from, int $to): string
    {
        $line = '';
        foreach (array_slice($this->pieces, $from, $to - $from) as $piece) {
            $line .= ($line !== '' && $piece['grade'] === self::SPACE_GRADE ? ' ' : '').$piece['text'];
        }

        return $line;
    }

    /**
     * End of the line starting at `$from`: the best break in its second half (of `$maxChars` when
     * that is the shorter limit), else the last one that fits, else the end of the unbreakable word.
     */
    private function lineEnd(int $from, int $maxChars): int
    {
        $width = 0;
        $chars = 0;
        $best = null;
        $bestGrade = 0;
        $count = count($this->pieces);
        for ($i = $from; $i < $count; $i++) {
            ['grade' => $grade, 'width' => $pieceWidth, 'units' => $units] = $this->pieces[$i];
            if ($i > $from && ($width * 2 >= $this->lineWidth || $chars * 2 >= $maxChars) && $grade >= $bestGrade) {
                $best = $i;
                $bestGrade = $grade;
            }
            $space = $i > $from && $grade === self::SPACE_GRADE ? 1 : 0;
            $width += $space + $pieceWidth;
            $chars += $space + $units;
            if ($width > $this->lineWidth || $chars > $maxChars) {
                return $best ?? max($i, $from + 1);
            }
        }

        return $count;
    }

    /**
     * Cuts a word at every place a line may break.
     *
     * @return non-empty-list<array{string, int}> the pieces, each with the grade of the break before it
     */
    private static function pieces(string $word): array
    {
        $pieces = [];
        $from = 0;
        $grade = self::SPACE_GRADE;
        preg_match_all(self::$breaks ??= self::breaks(), $word, $found, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
        $marks = self::wordMarks($word);
        foreach ($found as $break) {
            $at = $break[0][1];
            $next = count($break) - 1;
            if ($next > self::BY_WORD) {
                $next = self::wordGrade($next - self::BY_WORD, $marks[$at] ?? 0);
            }
            if ($next === 0) {
                continue;
            }
            $pieces[] = [substr($word, $from, $at - $from), $grade];
            $from = $at;
            $grade = $next;
        }
        $pieces[] = [substr($word, $from), $grade];

        return $pieces;
    }

    /**
     * The syllable's grade corrected by the words around it: never inside a kept word, best next to a
     * connecting one, good at the edge of a kept one.
     */
    private static function wordGrade(int $grade, int $marks): int
    {
        return match (true) {
            ($marks & self::KEEP) !== 0 => 0,
            ($marks & self::PREFER) !== 0 => 4,
            ($marks & self::EDGE) !== 0 => 3,
            default => $grade,
        };
    }

    /** @return array<int, int> what the listed words say about the break at each byte offset */
    private static function wordMarks(string $text): array
    {
        $marks = [];
        foreach (self::LISTS as $script => [$before, $after, $keep]) {
            if (self::count($script, $text) === 0) {
                continue;
            }
            foreach (explode(' ', $before) as $word) {
                self::mark($marks, $text, $word, [0], self::PREFER);
            }
            foreach (explode(' ', $after) as $word) {
                self::mark($marks, $text, $word, [strlen($word)], self::PREFER);
            }
            foreach (explode(' ', $keep) as $word) {
                self::mark($marks, $text, $word, [0, strlen($word)], self::EDGE);
                self::mark($marks, $text, $word, range(3, strlen($word) - 3, 3), self::KEEP);
            }
        }

        return $marks;
    }

    /**
     * Marks the given byte offsets of every occurrence of the word, overlapping ones included.
     *
     * @param  array<int, int>  $marks
     * @param  list<int>  $offsets
     */
    private static function mark(array &$marks, string $text, string $word, array $offsets, int $mark): void
    {
        for ($at = strpos($text, $word); $at !== false; $at = strpos($text, $word, $at + 1)) {
            foreach ($offsets as $offset) {
                $marks[$at + $offset] = ($marks[$at + $offset] ?? 0) | $mark;
            }
        }
    }

    /**
     * Matches the character after each possible break, with as many groups as the grade of the break,
     * 1 to 5 (best), plus {@see self::BY_WORD} where the words around it count. The first rule that
     * applies decides.
     */
    private static function breaks(): string
    {
        $rules = '';
        foreach (self::rules() as [$condition, $grade]) {
            $rules .= ($rules === '' ? '' : '|').$condition.str_repeat('()', $grade);
        }

        return '/(?<=.)(?!['.self::ATTACHED.'])(?<!\x{200D})(?|'.$rules.')./su';
    }

    /**
     * What stands around a break, as lookbehinds and lookaheads, and the grade of the break.
     *
     * @return non-empty-list<array{string, int<1, 8>}>
     */
    private static function rules(): array
    {
        $glued = '(?<!['.preg_quote(self::NO_LINE_END, '/').'])(?!['.preg_quote(self::NO_LINE_START, '/').'])'
            .'(?!(?<=['.self::DIGITS.'])['.self::DIGITS.'])';
        $clause = '['.preg_quote(self::CLAUSE_END, '/').']';
        $open = $glued.'(?<!'.$clause.')';
        $rules = [
            ['(?<=\x{200B})', 5],
            [$glued.'(?<='.$clause.')(?:(?<=['.self::CJK.self::CJK_MARKS.self::UNSPACED.'])|(?=['.self::CJK.self::UNSPACED.']))', 5],
        ];
        foreach ([...self::blockRules(), ...self::cjkRules()] as [$condition, $grade]) {
            $rules[] = [$open.$condition, $grade];
        }

        return $rules;
    }

    /** @return list<array{string, int<1, 8>}> */
    private static function blockRules(): array
    {
        $thai = self::inside(self::THAI).'(?![\x{E2F}-\x{E3A}\x{E45}-\x{E4E}])(?<![\x{E31}\x{E40}-\x{E44}\x{E47}])(?!.[\x{E34}-\x{E39}]?\x{E4C})';
        $lao = self::inside(self::LAO).'(?![\x{EAF}-\x{EBD}\x{EC5}-\x{ECE}])(?<![\x{EB1}\x{EBB}\x{EC0}-\x{EC4}\x{EC7}])(?!.[\x{EB4}-\x{EB9}]?\x{ECC})';
        $khmer = self::inside(self::KHMER).'(?<!\x{17D2})(?![\x{17B4}-\x{17D5}\x{17D7}\x{17DD}])';
        $burmese = self::inside(self::BURMESE).'(?<!\x{1039})(?![\x{102B}-\x{103E}\x{1056}-\x{1059}\x{105E}-\x{1060}\x{1062}-\x{1064}\x{1067}-\x{106D}\x{1071}-\x{1074}\x{1082}-\x{108D}\x{108F}\x{109A}-\x{109D}])(?!.(?:[\x{1039}\x{103A}]|\x{1037}\x{103A}))';
        $rules = [
            [$thai.'(?<=\x{E46})', 4],
            [$lao.'(?<=\x{EC6})', 4],
            [$khmer.'(?<=[\x{17D4}\x{17D5}\x{17D7}])', 5],
            [$thai.'(?<=\x{E30})(?=[\x{E40}-\x{E44}])', 2 + self::BY_WORD],
            [$thai.'(?:(?=[\x{E40}-\x{E44}])|(?<=\x{E4C}))', 3 + self::BY_WORD],
            [$thai, 1 + self::BY_WORD],
            [$lao.'(?<=\x{EB0})(?=[\x{EC0}-\x{EC4}])', 2 + self::BY_WORD],
            [$lao.'(?:(?=[\x{EC0}-\x{EC4}])|(?<=\x{ECC}))', 3 + self::BY_WORD],
            [$lao, 1 + self::BY_WORD],
            [$khmer, 1 + self::BY_WORD],
            [$burmese, 2 + self::BY_WORD],
            [self::inside(self::TIBETAN).'(?<=\x{F0B})(?![\x{F0B}-\x{F14}])', 3],
        ];
        foreach ([self::THAI, self::LAO, self::KHMER, self::BURMESE, self::TIBETAN] as $block) {
            $rules[] = [self::edge($block), 3];
        }

        return $rules;
    }

    /** @return list<array{string, int<1, 8>}> */
    private static function cjkRules(): array
    {
        return [
            ['(?<=[0-9\x{FF10}-\x{FF19}])(?=['.self::CJK.'])', 1],
            [self::edge(self::CJK), 3],
            ['(?<=['.self::ZH_AFTER.'])(?=['.self::HAN.'])', 4],
            ['(?<=['.self::HAN.'])(?=['.self::ZH_BEFORE.'])', 4],
            ['(?<=['.self::CJK.'])(?=['.self::HIRAGANA.'])', 2],
            ['(?<=['.self::HIRAGANA.'])(?=['.self::CJK.'])', 4],
            [self::inside(self::KATAKANA), 1],
            [self::inside(self::CJK), 3],
        ];
    }

    private static function inside(string $set): string
    {
        return '(?<=['.$set.'])(?=['.$set.'])';
    }

    private static function edge(string $set): string
    {
        return '(?:(?<=['.$set.'])(?!['.$set.'])|(?<!['.$set.'])(?=['.$set.']))';
    }

    /**
     * The script that decides line length: the one a third or more of the characters belong to.
     *
     * @return 'wide'|'stacked'|'other'
     */
    private static function scriptOf(string $chars): string
    {
        $third = mb_strlen($chars, 'UTF-8') / 3;

        return match (true) {
            self::count(self::WIDE, $chars) >= $third => 'wide',
            self::count(self::UNSPACED, $chars) >= $third => 'stacked',
            default => 'other',
        };
    }

    /**
     * Columns the text takes: none for marks, two for wide characters in a wide script.
     *
     * @param 'wide'|'stacked'|'other' $script
     */
    private static function width(string $text, string $script): int
    {
        return $script === 'other' ? Time::length($text)
            : self::count('^'.self::ZERO_WIDTH, $text) + ($script === 'wide' ? self::count(self::WIDE, $text) - self::count('\x{3099}\x{309A}', $text) : 0);
    }

    /** How many characters of the set the text has. */
    private static function count(string $set, string $text): int
    {
        return (int) preg_match_all('/['.$set.']/u', $text);
    }
}

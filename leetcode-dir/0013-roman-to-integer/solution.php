class Solution {

    /**
     * @param String $s
     * @return Integer
     */
    function romanToInt($s) {

        $roman = [
            "I" => 1,
            "V" => 5,
            "X" => 10,
            "L" => 50,
            "C" => 100,
            "D" => 500,
            "M" => 1000
        ];

        $spaceRemove = str_replace(" ", "", $s);
        $romanUpper = strtoupper($spaceRemove);
        $stringCount = strlen($romanUpper);
        $romanArr = str_split($romanUpper);
        $result = 0;


        for ( $i = 0; $i < $stringCount; $i++ ) {

            $romanKey = $romanArr[$i];
            $number = $roman[$romanKey];

            $nextKey = $i + 1;
            $nextRomanKey = $romanArr[$nextKey];

            if ( $nextRomanKey ) {

                $nextNumber = $roman[$nextRomanKey];

                if ( $number < $nextNumber ) { 
                    $numCalc = $nextNumber - $number;
                    $result = $result + $numCalc;
                    $i++; 
                    continue;
                } else {
                    $result = $result + $number;
                }

            } else {
                $result = $result + $number;
            }

        }


        return $result;
        
    }
}

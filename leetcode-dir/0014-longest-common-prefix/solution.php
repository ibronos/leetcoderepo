class Solution {

    /**
     * @param String[] $strs
     * @return String
     */
    function longestCommonPrefix($strs) {

        $result = "";
        $break = false;
        $indArr = 0;

        $indChar = 0;
        $firstWord = $strs[$indChar]; //flower      

        $lastItem =  count($strs) - 1;

        if ( count($strs) == 1 ) {
            $result = $firstWord;
            return $result;
        }

        for(;;) {

            if($break){
                break;
            }

            for ( $i = 1; $i < count($strs); $i++ ) {

                if ( 
                    $firstWord[$indChar] != $strs[$i][$indChar] ||
                    $strs[$i][$indChar] == ""
                ) {
                    $break = true;
                    break;
                }
                else {
                    if ( $i == $lastItem) {
                        $result .= $strs[$i][$indChar];
                    }
                }



            }

            $indArr++;
            $indChar++;

        }


        return $result;
        



    }
}

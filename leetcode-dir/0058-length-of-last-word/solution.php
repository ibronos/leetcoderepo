class Solution {

    /**
     * @param String $s
     * @return Integer
     */
    function lengthOfLastWord($s) {

        $chars = str_split($s);
        $result = 0;
        $isWord = 0;

        for ( $i = count($chars) - 1; $i >= 0; $i-- ) {

            if ( $isWord == 2 ) {
                break;
            }

            if( $chars[$i] != " " ) {
                $isWord = 1;
                $result = $result + 1;
            } 
            else {
                if ( $isWord == 1 ){
                    $isWord = 2;
                }
            }

        }

        return $result;

    }
}

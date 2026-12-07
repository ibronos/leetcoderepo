/**
 * @param {number} n
 * @return {number}
 */
var climbStairs = function(n) {

    return fibonacciKeN(n+1);
    
};


// Thanks google
function fibonacciKeN(n, memo = {}) {

    if (n <= 0) return 0;
    if (n === 1) return 1;
    if (memo[n]) return memo[n];

    memo[n] = fibonacciKeN(n - 1, memo) + fibonacciKeN(n - 2, memo);

    return memo[n];

}
    

# Write your MySQL query statement below
WITH counted_col AS (
    SELECT 
        *, 
        COUNT(*) OVER (PARTITION BY num) AS num_count
    FROM MyNumbers
)
select MAX(num) as num
from counted_col 
where num_count = 1






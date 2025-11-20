<?php
declare(strict_types=1);

namespace Churinvm\brackets;

class Engine
{
    public function getSql(string $brackets): string
    {
//        set @word = '(((())()((()()())((((((()())()))(()()()(((()))))))';
        $sql_query = <<<SQL
with recursive cte as (
    select ${$brackets} as word, left(${brackets}, 1) as val, 1 as idx
    union all
    select word, substring(word, idx + 1, 1), idx + 1
    from cte
    where idx < char_length(word)
)

select (select total from (select idx, (@cursum := @cursum + IF(val = '(', 1, -1)) as total from cte, (select @cursum := 0) as var order by idx) as tt order by tt.idx DESC limit 1 ) as total,
    (select idx from cte, (select @cursum := 0) as var where (@cursum := @cursum + IF(val = '(', 1, -1)) < 0 order by idx limit 1) as below_null_index;
    SQL;
        return $sql_query;
    }

    public function getPhpResult (string $brackets): array
    {
        $brackets_array = str_split($brackets);
        $cur_sum =0;
        foreach ($brackets_array as $idx => $bracket)
        {
            if ($bracket == '(')
            {
                $cur_sum++;
            }
            else
            {
                $cur_sum--;
            }
            if($cur_sum < 0)
            {
                return [$cur_sum, $idx];
            }
        }
        return [$cur_sum, null];
    }
}
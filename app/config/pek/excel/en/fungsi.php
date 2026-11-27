<?php

declare(strict_types=1);

/**
 * English version of ../fungsi.php (function pages /en/excel/reference/<name>). Keys, order, argument names, required flags,
 * error codes, related functions and grid sizes must match the Malay file (alat/semak-kandungan.php). Every example is
 * computed by the site's formula engine in the gate (ujian/uji_fungsi.py) and must equal 'hasil'.
 */
$produk = [['Code', 'Product', 'Price (RM)'], ['P001', 'Pen', 2.5], ['P002', 'Notebook', 7.9], ['P003', 'File', 4.2], ['P004', 'Ruler', 1.5]];
$jualan = [['Region', 'Product', 'Sales (RM)'], ['North', 'Pen', 1200], ['South', 'Pen', 800], ['North', 'File', 500],
    ['East', 'Pen', 650], ['North', 'Pen', 300]];

return [
    'VLOOKUP' => [
        'ringkas' => 'Looks for a value in the first column of a table, then returns a value from another column in the same row.',
        'argumen' => [
            ['nama' => 'lookup_value', 'wajib' => true, 'terang' => 'The value to look for, such as a product code. It must be in the first column of <code>table_array</code>.'],
            ['nama' => 'table_array', 'wajib' => true, 'terang' => 'The table range. Its first column is searched, and the result column must be to its right.'],
            ['nama' => 'col_index_num', 'wajib' => true, 'terang' => 'The column number of the result within <code>table_array</code>, counted from the left: 1 is the first column, 2 the second, and so on.'],
            ['nama' => 'range_lookup', 'wajib' => false, 'terang' => '<code>FALSE</code> or <code>0</code> for an exact match. <code>TRUE</code>, <code>1</code>, or left empty for an approximate match, which needs the first column sorted in ascending order.'],
        ],
        'contoh' => [
            ['tajuk' => 'Find a price by product code', 'grid' => $produk, 'f' => '=VLOOKUP("P003",A2:C5,3,FALSE)', 'hasil' => '4.2',
                'terang' => 'Excel looks for P003 in column A, then takes the value from the third column (Price) in the same row. <code>FALSE</code> makes sure only an exact match is accepted.'],
            ['tajuk' => 'Turn marks into grades (approximate match)', 'grid' => [['Minimum mark', 'Grade'], [0, 'F'], [40, 'D'], [50, 'C'], [65, 'B'], [80, 'A']],
                'f' => '=VLOOKUP(72,A2:B6,2,TRUE)', 'hasil' => 'B',
                'terang' => 'With <code>TRUE</code>, Excel picks the largest value that does not exceed 72, which is 65, and returns B. This only works when the first column is sorted in ascending order.'],
        ],
        'ralat' => [
            ['kod' => '#N/A', 'terang' => 'The value is not in the first column. Common causes: extra spaces in the data (clean them with <code>TRIM</code>), numbers stored as text, or a code that really is missing.'],
            ['kod' => '#REF!', 'terang' => '<code>col_index_num</code> is larger than the number of columns in <code>table_array</code>.'],
            ['kod' => '#VALUE!', 'terang' => '<code>col_index_num</code> is less than 1.'],
        ],
        'petua' => [
            'Put <code>FALSE</code> as the last argument when you look up codes, names, or ID numbers. Without it, VLOOKUP uses an approximate match and can return the wrong row without any error.',
            'Lock the range with $ signs (<code>$A$2:$C$5</code>) before you copy the formula down, so the range does not shift.',
            'VLOOKUP cannot look to the left. Use <code>XLOOKUP</code>, or <code>INDEX</code> with <code>MATCH</code>, when the result column is to the left of the lookup column.',
        ],
        'berkaitan' => ['XLOOKUP', 'INDEX', 'MATCH', 'IFERROR', 'HLOOKUP'],
        'tanya' => 'Why does my VLOOKUP return #N/A?',
    ],
    'XLOOKUP' => [
        'versi' => 'Microsoft 365 and Excel 2021 or later',
        'ringkas' => 'Looks for a value in one range and returns the item at the same position in another range. It matches exactly by default, can look to the left, and can show fallback text when nothing matches.',
        'argumen' => [
            ['nama' => 'lookup_value', 'wajib' => true, 'terang' => 'The value to look for.'],
            ['nama' => 'lookup_array', 'wajib' => true, 'terang' => 'The single column or row to search.'],
            ['nama' => 'return_array', 'wajib' => true, 'terang' => 'The range to return values from. It must have the same number of rows as <code>lookup_array</code>.'],
            ['nama' => 'if_not_found', 'wajib' => false, 'terang' => 'The value or text to show when nothing matches, such as <code>"Not found"</code>. If empty, the result is <code>#N/A</code>.'],
            ['nama' => 'match_mode', 'wajib' => false, 'terang' => '<code>0</code> exact match (default). <code>-1</code> exact or next smaller item. <code>1</code> exact or next larger item. <code>2</code> wildcard match with <code>*</code> and <code>?</code>.'],
            ['nama' => 'search_mode', 'wajib' => false, 'terang' => '<code>1</code> search from the first item (default). <code>-1</code> search from the last item. <code>2</code> and <code>-2</code> binary search on data sorted in ascending or descending order.'],
        ],
        'contoh' => [
            ['tajuk' => 'Find a price by product code', 'grid' => $produk, 'f' => '=XLOOKUP("P003",A2:A5,C2:C5,"Not found")', 'hasil' => '4.2',
                'terang' => 'Excel looks for P003 in A2:A5 and returns the value at the same position in C2:C5. Change P003 to P009 to see the fallback text Not found.'],
            ['tajuk' => 'Look to the left', 'grid' => $produk, 'f' => '=XLOOKUP("File",B2:B5,A2:A5)', 'hasil' => 'P003',
                'terang' => 'The result column (A) is to the left of the lookup column (B). VLOOKUP cannot do this lookup.'],
        ],
        'ralat' => [
            ['kod' => '#N/A', 'terang' => 'Nothing matches and <code>if_not_found</code> is empty.'],
            ['kod' => '#VALUE!', 'terang' => '<code>lookup_array</code> and <code>return_array</code> are different sizes.'],
            ['kod' => '#NAME?', 'terang' => 'That Excel version has no XLOOKUP, for example Excel 2019 and earlier. Use <code>INDEX</code> with <code>MATCH</code>.'],
        ],
        'petua' => [
            'XLOOKUP is available in Microsoft 365, Excel 2021, Excel 2024, and Excel for the web. A file opened in Excel 2019 shows <code>#NAME?</code>.',
            'The <code>if_not_found</code> argument replaces the <code>IFERROR</code> wrapper often used with VLOOKUP.',
            '<code>return_array</code> can hold several columns. The results spill into the cells to the right.',
        ],
        'berkaitan' => ['VLOOKUP', 'XMATCH', 'INDEX', 'MATCH', 'FILTER'],
        'tanya' => 'When should I use XLOOKUP instead of VLOOKUP?',
    ],
    'IF' => [
        'ringkas' => 'Tests a condition, then returns one value when the condition is true and another value when it is false.',
        'argumen' => [
            ['nama' => 'logical_test', 'wajib' => true, 'terang' => 'The condition, which evaluates to TRUE or FALSE, such as <code>B2&gt;=50</code>.'],
            ['nama' => 'value_if_true', 'wajib' => true, 'terang' => 'The value when the condition is true. Text must be in quotes, such as <code>"Pass"</code>.'],
            ['nama' => 'value_if_false', 'wajib' => false, 'terang' => 'The value when the condition is false. If left empty, the result is FALSE.'],
        ],
        'contoh' => [
            ['tajuk' => 'Pass or fail by mark', 'grid' => [['Student', 'Mark'], ['Aina', 72], ['Badrul', 45], ['Chong', 50]],
                'f' => '=IF(B2>=50,"Pass","Fail")', 'hasil' => 'Pass',
                'terang' => 'Aina\'s mark (72) is greater than or equal to 50, so IF returns Pass. Change B2 to B3 to see Fail.'],
        ],
        'ralat' => [
            ['kod' => '#NAME?', 'terang' => 'Text written without quotes, such as <code>=IF(B2&gt;=50,Pass,Fail)</code>. Excel reads Pass as a name that does not exist.'],
            ['kod' => 'FALSE', 'terang' => 'The condition is false and <code>value_if_false</code> is empty.'],
        ],
        'petua' => [
            'Combine with <code>AND</code> or <code>OR</code> for several conditions: <code>=IF(AND(B2&gt;=50,C2="Present"),"Pass","Fail")</code>.',
            'For more than two outcomes, <code>IFS</code> (Excel 2019 and Microsoft 365) is easier to read than nested IFs.',
            'Use <code>""</code> as a value to show an empty cell.',
        ],
        'berkaitan' => ['IFS', 'AND', 'OR', 'IFERROR', 'COUNTIF'],
        'tanya' => 'How do I write an IF with three outcomes?',
    ],
    'IFERROR' => [
        'ringkas' => 'Returns a fallback value when a formula produces an error, and the formula result itself when there is no error.',
        'argumen' => [
            ['nama' => 'value', 'wajib' => true, 'terang' => 'The formula or value to check, such as a VLOOKUP formula.'],
            ['nama' => 'value_if_error', 'wajib' => true, 'terang' => 'The value to show when <code>value</code> is an error: <code>#N/A</code>, <code>#VALUE!</code>, <code>#REF!</code>, <code>#DIV/0!</code>, <code>#NUM!</code>, <code>#NAME?</code>, or <code>#NULL!</code>.'],
        ],
        'contoh' => [
            ['tajuk' => 'Fallback text when a lookup fails', 'grid' => $produk, 'f' => '=IFERROR(VLOOKUP("P009",A2:C5,3,FALSE),"Not found")', 'hasil' => 'Not found',
                'terang' => 'P009 is not in the list, so VLOOKUP returns <code>#N/A</code> and IFERROR shows Not found. Change P009 to P002 to see the real price.'],
        ],
        'ralat' => [
            ['kod' => '#DIV/0!', 'terang' => 'Division by zero, such as <code>=A2/B2</code> when B2 is empty. <code>=IFERROR(A2/B2,0)</code> shows 0.'],
        ],
        'petua' => [
            'IFERROR hides ALL errors, including real mistakes such as a wrong range. For lookups, <code>IFNA</code> is safer because it only catches <code>#N/A</code>.',
            'In Microsoft 365 and Excel 2021 or later, XLOOKUP has its own <code>if_not_found</code> argument, so lookups do not need IFERROR.',
        ],
        'berkaitan' => ['IFNA', 'ISERROR', 'VLOOKUP', 'XLOOKUP'],
        'tanya' => 'When should I use IFERROR and when IFNA?',
    ],
    'SUMIF' => [
        'ringkas' => 'Adds the values in a range that meet one condition.',
        'argumen' => [
            ['nama' => 'range', 'wajib' => true, 'terang' => 'The range checked against the condition, such as the Region column.'],
            ['nama' => 'criteria', 'wajib' => true, 'terang' => 'The condition: a value (<code>"North"</code>), a comparison (<code>"&gt;1000"</code>), a wildcard (<code>"Pen*"</code>), or a cell reference (<code>"&gt;"&amp;E1</code>).'],
            ['nama' => 'sum_range', 'wajib' => false, 'terang' => 'The range to add. If empty, the values in <code>range</code> itself are added.'],
        ],
        'contoh' => [
            ['tajuk' => 'Total sales for one region', 'grid' => $jualan, 'f' => '=SUMIF(A2:A6,"North",C2:C6)', 'hasil' => '2000',
                'terang' => 'The three North rows are added: 1200 + 500 + 300 = 2000. Try <code>=SUMIF(C2:C6,"&gt;=600")</code> to add every sale of 600 or more.'],
        ],
        'ralat' => [
            ['kod' => '0', 'terang' => 'A result of 0 even though matches seem to exist: the numbers in <code>sum_range</code> are stored as text, or the data has extra spaces.'],
        ],
        'petua' => [
            'The SUMIF argument order is <code>range</code>, <code>criteria</code>, <code>sum_range</code>. SUMIFS starts with <code>sum_range</code> instead.',
            'Operators in a condition go in quotes and are joined with &amp; when you refer to a cell: <code>"&gt;="&amp;E1</code>.',
            'Conditions are not case-sensitive: "north" matches "North".',
        ],
        'berkaitan' => ['SUMIFS', 'COUNTIF', 'AVERAGEIF', 'SUM'],
        'tanya' => 'How do I use SUMIF with a date condition?',
    ],
    'SUMIFS' => [
        'ringkas' => 'Adds the values that meet ALL the conditions given, such as region North and product Pen.',
        'argumen' => [
            ['nama' => 'sum_range', 'wajib' => true, 'terang' => 'The range to add.'],
            ['nama' => 'criteria_range1', 'wajib' => true, 'terang' => 'The first range to check.'],
            ['nama' => 'criteria1', 'wajib' => true, 'terang' => 'The condition for <code>criteria_range1</code>.'],
            ['nama' => 'criteria_range2, criteria2, …', 'wajib' => false, 'terang' => 'More range and condition pairs, up to 127 pairs. All ranges must be the same size.'],
        ],
        'contoh' => [
            ['tajuk' => 'Total sales by two conditions', 'grid' => $jualan, 'f' => '=SUMIFS(C2:C6,A2:A6,"North",B2:B6,"Pen")', 'hasil' => '1500',
                'terang' => 'Only rows that are North and Pen are added: 1200 + 300 = 1500. The North row for File is not counted.'],
        ],
        'ralat' => [
            ['kod' => '#VALUE!', 'terang' => 'The ranges are different sizes, such as <code>C2:C6</code> with <code>A2:A5</code>.'],
        ],
        'petua' => [
            'Every condition must be true on the same row. For "or", add two SUMIFS: <code>=SUMIFS(C2:C6,A2:A6,"North")+SUMIFS(C2:C6,A2:A6,"East")</code>.',
            'For a date range, put two conditions on the same column: <code>"&gt;="&amp;E1</code> and <code>"&lt;="&amp;E2</code>.',
            '<code>sum_range</code> is the first argument, unlike SUMIF.',
        ],
        'berkaitan' => ['SUMIF', 'COUNTIFS', 'AVERAGEIFS', 'SUMPRODUCT'],
        'tanya' => 'How do I use SUMIFS with two criteria?',
    ],
    'COUNTIF' => [
        'ringkas' => 'Counts the cells in a range that meet one condition.',
        'argumen' => [
            ['nama' => 'range', 'wajib' => true, 'terang' => 'The range to count.'],
            ['nama' => 'criteria', 'wajib' => true, 'terang' => 'The condition: text (<code>"North"</code>), a comparison (<code>"&gt;=50"</code>), a wildcard (<code>"P*"</code>), or a cell reference.'],
        ],
        'contoh' => [
            ['tajuk' => 'Count the rows for one region', 'grid' => $jualan, 'f' => '=COUNTIF(A2:A6,"North")', 'hasil' => '3',
                'terang' => 'Three cells in A2:A6 say North. Try <code>=COUNTIF(C2:C6,"&gt;=800")</code> to count sales of 800 or more.'],
        ],
        'ralat' => [
            ['kod' => '0', 'terang' => 'A result of 0 even though matches seem to exist: the data has extra spaces, or numbers are stored as text when the condition compares numbers.'],
        ],
        'petua' => [
            'COUNTIF is not case-sensitive.',
            'To count cells that are not empty, use <code>"&lt;&gt;"</code> as the condition, or <code>COUNTA</code>.',
            'For several conditions at once, use <code>COUNTIFS</code>.',
        ],
        'berkaitan' => ['COUNTIFS', 'COUNTA', 'SUMIF', 'COUNTBLANK'],
        'tanya' => 'How do I count the students who passed?',
    ],
    'COUNTIFS' => [
        'ringkas' => 'Counts the rows that meet ALL the conditions given.',
        'argumen' => [
            ['nama' => 'criteria_range1', 'wajib' => true, 'terang' => 'The first range to check.'],
            ['nama' => 'criteria1', 'wajib' => true, 'terang' => 'The condition for <code>criteria_range1</code>.'],
            ['nama' => 'criteria_range2, criteria2, …', 'wajib' => false, 'terang' => 'More range and condition pairs, up to 127 pairs. All ranges must be the same size.'],
        ],
        'contoh' => [
            ['tajuk' => 'Count rows by two conditions', 'grid' => $jualan, 'f' => '=COUNTIFS(A2:A6,"North",C2:C6,">=500")', 'hasil' => '2',
                'terang' => 'The North rows with sales of 500 or more are 1200 and 500. The North row worth 300 is not counted.'],
        ],
        'ralat' => [
            ['kod' => '#VALUE!', 'terang' => 'The ranges are different sizes.'],
        ],
        'petua' => [
            'Every condition must be true on the same row.',
            'Two conditions on the same column give a range of values: <code>=COUNTIFS(C2:C6,"&gt;=500",C2:C6,"&lt;=1000")</code>.',
        ],
        'berkaitan' => ['COUNTIF', 'SUMIFS', 'AVERAGEIFS'],
        'tanya' => 'How do I use COUNTIFS with a date range?',
    ],
    'INDEX' => [
        'ringkas' => 'Returns the value at a given position in a range, by row number and column number.',
        'argumen' => [
            ['nama' => 'array', 'wajib' => true, 'terang' => 'A range or array.'],
            ['nama' => 'row_num', 'wajib' => true, 'terang' => 'The row number within the range, counted from the top of that range, not from row 1 of the worksheet.'],
            ['nama' => 'column_num', 'wajib' => false, 'terang' => 'The column number within the range. To return one cell from a range with several columns, give both <code>row_num</code> and <code>column_num</code>.'],
        ],
        'contoh' => [
            ['tajuk' => 'Take the third item', 'grid' => $produk, 'f' => '=INDEX(B2:B5,3)', 'hasil' => 'File',
                'terang' => 'The third item in B2:B5 is File.'],
            ['tajuk' => 'INDEX with MATCH (look to the left)', 'grid' => $produk, 'f' => '=INDEX(A2:A5,MATCH("File",B2:B5,0))', 'hasil' => 'P003',
                'terang' => '<code>MATCH</code> gives the position of File in B2:B5, which is 3, and INDEX takes the third item in A2:A5. This pair works in every Excel version and can look to the left.'],
        ],
        'ralat' => [
            ['kod' => '#REF!', 'terang' => '<code>row_num</code> or <code>column_num</code> is outside the range.'],
        ],
        'petua' => [
            '<code>row_num</code> counts within the range: in B2:B5, row 1 is B2.',
            'INDEX with MATCH replaces XLOOKUP in Excel 2019 and earlier.',
        ],
        'berkaitan' => ['MATCH', 'XLOOKUP', 'VLOOKUP', 'CHOOSE'],
        'tanya' => 'How do INDEX and MATCH work together?',
    ],
    'MATCH' => [
        'ringkas' => 'Returns the position of a value in a range as a number, not the value itself.',
        'argumen' => [
            ['nama' => 'lookup_value', 'wajib' => true, 'terang' => 'The value to look for.'],
            ['nama' => 'lookup_array', 'wajib' => true, 'terang' => 'The single column or row to search.'],
            ['nama' => 'match_type', 'wajib' => false, 'terang' => '<code>0</code> exact match. <code>1</code> or empty: the largest value less than or equal to <code>lookup_value</code>, with the range sorted in ascending order. <code>-1</code>: the smallest value greater than or equal to <code>lookup_value</code>, with the range sorted in descending order.'],
        ],
        'contoh' => [
            ['tajuk' => 'Position of a code in a list', 'grid' => $produk, 'f' => '=MATCH("P003",A2:A5,0)', 'hasil' => '3',
                'terang' => 'P003 is in the third position in A2:A5. The position counts within the range, not the worksheet row number (row 4).'],
        ],
        'ralat' => [
            ['kod' => '#N/A', 'terang' => 'Nothing matches, or <code>match_type</code> 1 or -1 is used on unsorted data.'],
        ],
        'petua' => [
            'Put <code>0</code> as <code>match_type</code> for codes, names, and IDs. The default is 1 (approximate match).',
            'In Microsoft 365 and Excel 2021 or later, <code>XMATCH</code> matches exactly by default.',
        ],
        'berkaitan' => ['INDEX', 'XMATCH', 'VLOOKUP', 'XLOOKUP'],
        'tanya' => 'What is the difference between MATCH and XMATCH?',
    ],
];

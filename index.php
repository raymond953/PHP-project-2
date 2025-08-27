<?php include("student_data.php");?>
<?php include("header.php");?>


                     
                        
                           <?php
                    // Sample data - replace this with your actual data or include
                    $students = [
                        ["name" => "Emily Johnson", "grade" => 92],
                        ["name" => "Michael Smith", "grade" => 85],
                        ["name" => "Sarah Williams", "grade" => 78],
                        ["name" => "David Brown", "grade" => 65],
                        ["name" => "Jennifer Davis", "grade" => 95],
                        ["name" => "Christopher Miller", "grade" => 58],
                        ["name" => "Amanda Wilson", "grade" => 88],
                        ["name" => "James Taylor", "grade" => 72]
                    ];
                    
                    // Initialize counters
                    $passCount = 0;
                    $averageCount = 0;
                    $failCount = 0;
                    $totalScore = 0;

                    // Loop through each student
                    foreach ($students as $student) {
                        $name = $student["name"];
                        $score = $student["grade"];
                        $letterGrade = "";
                        $remark = "";
                        $gradeClass = "";
                        $totalScore += $score;

                        // Determine letter grade and remark
                        if ($score >= 70) {
                            $letterGrade = "A";
                            $remark = "Excellent";
                            $gradeClass = "grade-a";
                            $passCount++;
                        } elseif ($score >= 60) {
                            $letterGrade = "B";
                            $remark = "Good";
                            $gradeClass = "grade-b";
                            $passCount++;
                        } elseif ($score >= 50) {
                            $letterGrade = "C";
                            $remark = "Average";
                            $gradeClass = "grade-c";
                            $averageCount++;
                        } elseif ($score >= 40) {
                            $letterGrade = "D";
                            $remark = "Needs Improvement";
                            $gradeClass = "grade-d";
                            $averageCount++;
                        } else {
                            $letterGrade = "F";
                            $remark = "Fail";
                            $gradeClass = "grade-f";
                            $failCount++;
                        }

                        // Output the student row
                        echo "<tr>";
                        echo "<td>$name</td>";
                        echo "<td>$score</td>";
                        echo "<td class='$gradeClass'>$letterGrade</td>";
                        echo "<td>$remark</td>";
                        echo "</tr>";
                    }
                    
                    // Calculate statistics
                    $totalStudents = count($students);
                    $averageScore = $totalStudents > 0 ? round($totalScore / $totalStudents, 1) : 0;
                    $passRate = $totalStudents > 0 ? round(($passCount + $averageCount) / $totalStudents * 100, 1) : 0;
                    $highestScore = $totalStudents > 0 ? max(array_column($students, 'grade')) : 0;
                    ?>

                  
                     </tbody>
    </table>
</main>
                    </body>
                    </html>
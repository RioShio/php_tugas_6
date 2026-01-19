<?php
    function hitungTotalNilai($nilai) {
        $total = 0; 

        
        foreach ($nilai as $n) {
            $total = $total + $n; 
        }

        return $total; 
    }

    
    $nilaiSiswa = [80, 90, 75, 85, 100];
    
   
    echo "Total nilai seluruh siswa adalah: " . hitungTotalNilai($nilaiSiswa);

  
?>
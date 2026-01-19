<?php
    function cekKelulusan($nilai){    
        if ($nilai >= 75) {
            echo "lulus";
        } else {
            echo "tidak lulus";
        }
        
    }

    cekKelulusan(80)
?>
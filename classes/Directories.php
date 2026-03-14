<?php

class Directories {

    public function createDirectory($foldername, $filecontent){

        $path = "directories/" . $foldername;

        // checking if directory already exists
        if(file_exists($path)){
            return [
                "success" => false,
                "message" => "A directory already exists with that name."
            ];
        }

        // trying to create directory
        if(!mkdir($path)){
            return [
                "success" => false,
                "message" => "Error: Directory could not be created."
            ];
        }

        // creating readme.txt file
        $filename = $path . "/readme.txt";

        $file = fopen($filename, "w");

        if(!$file){
            return [
                "success" => false,
                "message" => "Error: File could not be created."
            ];
        }

        fwrite($file, $filecontent);

        fclose($file);

        return [
            "success" => true,
            "path" => $filename
        ];
    }

}

?>

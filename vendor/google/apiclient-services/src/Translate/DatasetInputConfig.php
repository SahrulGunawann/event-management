<?php


namespace Google\Service\Translate;

class DatasetInputConfig extends \Google\Collection
{
  protected $collection_key = 'inputFiles';
  protected $inputFilesType = InputFile::class;
  protected $inputFilesDataType = 'array';

  
  public function setInputFiles($inputFiles)
  {
    $this->inputFiles = $inputFiles;
  }
  
  public function getInputFiles()
  {
    return $this->inputFiles;
  }
}


class_alias(DatasetInputConfig::class, 'Google_Service_Translate_DatasetInputConfig');

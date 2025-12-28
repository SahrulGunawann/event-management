<?php


namespace Google\Service\Translate;

class ImportDataRequest extends \Google\Model
{
  protected $inputConfigType = DatasetInputConfig::class;
  protected $inputConfigDataType = '';

  
  public function setInputConfig(DatasetInputConfig $inputConfig)
  {
    $this->inputConfig = $inputConfig;
  }
  
  public function getInputConfig()
  {
    return $this->inputConfig;
  }
}


class_alias(ImportDataRequest::class, 'Google_Service_Translate_ImportDataRequest');

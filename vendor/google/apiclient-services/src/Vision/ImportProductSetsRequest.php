<?php


namespace Google\Service\Vision;

class ImportProductSetsRequest extends \Google\Model
{
  protected $inputConfigType = ImportProductSetsInputConfig::class;
  protected $inputConfigDataType = '';

  
  public function setInputConfig(ImportProductSetsInputConfig $inputConfig)
  {
    $this->inputConfig = $inputConfig;
  }
  
  public function getInputConfig()
  {
    return $this->inputConfig;
  }
}


class_alias(ImportProductSetsRequest::class, 'Google_Service_Vision_ImportProductSetsRequest');

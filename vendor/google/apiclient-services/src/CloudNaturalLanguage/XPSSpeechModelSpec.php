<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSSpeechModelSpec extends \Google\Collection
{
  protected $collection_key = 'subModelSpecs';
  
  public $datasetId;
  
  public $language;
  protected $subModelSpecsType = XPSSpeechModelSpecSubModelSpec::class;
  protected $subModelSpecsDataType = 'array';

  
  public function setDatasetId($datasetId)
  {
    $this->datasetId = $datasetId;
  }
  
  public function getDatasetId()
  {
    return $this->datasetId;
  }
  
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
  }
  
  public function setSubModelSpecs($subModelSpecs)
  {
    $this->subModelSpecs = $subModelSpecs;
  }
  
  public function getSubModelSpecs()
  {
    return $this->subModelSpecs;
  }
}


class_alias(XPSSpeechModelSpec::class, 'Google_Service_CloudNaturalLanguage_XPSSpeechModelSpec');

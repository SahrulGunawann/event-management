<?php


namespace Google\Service\ServiceConsumerManagement;

class CommonLanguageSettings extends \Google\Collection
{
  protected $collection_key = 'destinations';
  
  public $destinations;
  
  public $referenceDocsUri;
  protected $selectiveGapicGenerationType = SelectiveGapicGeneration::class;
  protected $selectiveGapicGenerationDataType = '';

  
  public function setDestinations($destinations)
  {
    $this->destinations = $destinations;
  }
  
  public function getDestinations()
  {
    return $this->destinations;
  }
  
  public function setReferenceDocsUri($referenceDocsUri)
  {
    $this->referenceDocsUri = $referenceDocsUri;
  }
  
  public function getReferenceDocsUri()
  {
    return $this->referenceDocsUri;
  }
  
  public function setSelectiveGapicGeneration(SelectiveGapicGeneration $selectiveGapicGeneration)
  {
    $this->selectiveGapicGeneration = $selectiveGapicGeneration;
  }
  
  public function getSelectiveGapicGeneration()
  {
    return $this->selectiveGapicGeneration;
  }
}


class_alias(CommonLanguageSettings::class, 'Google_Service_ServiceConsumerManagement_CommonLanguageSettings');

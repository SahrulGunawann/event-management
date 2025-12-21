<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2OutputConfig extends \Google\Model
{
  protected $gcsDestinationType = GoogleCloudDocumentaiV1beta2GcsDestination::class;
  protected $gcsDestinationDataType = '';
  
  public $pagesPerShard;

  
  public function setGcsDestination(GoogleCloudDocumentaiV1beta2GcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
  
  public function setPagesPerShard($pagesPerShard)
  {
    $this->pagesPerShard = $pagesPerShard;
  }
  
  public function getPagesPerShard()
  {
    return $this->pagesPerShard;
  }
}


class_alias(GoogleCloudDocumentaiV1beta2OutputConfig::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2OutputConfig');

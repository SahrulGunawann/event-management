<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1OutputConfig extends \Google\Model
{
  protected $gcsDestinationType = GoogleCloudDocumentaiV1beta1GcsDestination::class;
  protected $gcsDestinationDataType = '';
  
  public $pagesPerShard;

  
  public function setGcsDestination(GoogleCloudDocumentaiV1beta1GcsDestination $gcsDestination)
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


class_alias(GoogleCloudDocumentaiV1beta1OutputConfig::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1OutputConfig');

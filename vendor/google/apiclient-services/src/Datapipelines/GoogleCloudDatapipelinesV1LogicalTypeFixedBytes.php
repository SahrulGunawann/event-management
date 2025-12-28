<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1LogicalTypeFixedBytes extends \Google\Model
{
  
  public $sizeBytes;

  
  public function setSizeBytes($sizeBytes)
  {
    $this->sizeBytes = $sizeBytes;
  }
  
  public function getSizeBytes()
  {
    return $this->sizeBytes;
  }
}


class_alias(GoogleCloudDatapipelinesV1LogicalTypeFixedBytes::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1LogicalTypeFixedBytes');

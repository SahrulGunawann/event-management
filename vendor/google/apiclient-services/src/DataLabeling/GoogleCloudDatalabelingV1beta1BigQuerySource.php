<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1BigQuerySource extends \Google\Model
{
  
  public $inputUri;

  
  public function setInputUri($inputUri)
  {
    $this->inputUri = $inputUri;
  }
  
  public function getInputUri()
  {
    return $this->inputUri;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1BigQuerySource::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1BigQuerySource');

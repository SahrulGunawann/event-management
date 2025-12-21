<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1CsvInstruction extends \Google\Model
{
  
  public $gcsFileUri;

  
  public function setGcsFileUri($gcsFileUri)
  {
    $this->gcsFileUri = $gcsFileUri;
  }
  
  public function getGcsFileUri()
  {
    return $this->gcsFileUri;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1CsvInstruction::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1CsvInstruction');

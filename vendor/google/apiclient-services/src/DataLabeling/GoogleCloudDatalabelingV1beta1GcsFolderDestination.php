<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1GcsFolderDestination extends \Google\Model
{
  
  public $outputFolderUri;

  
  public function setOutputFolderUri($outputFolderUri)
  {
    $this->outputFolderUri = $outputFolderUri;
  }
  
  public function getOutputFolderUri()
  {
    return $this->outputFolderUri;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1GcsFolderDestination::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1GcsFolderDestination');

<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelExportFormat extends \Google\Collection
{
  protected $collection_key = 'exportableContents';
  
  public $exportableContents;
  
  public $id;

  
  public function setExportableContents($exportableContents)
  {
    $this->exportableContents = $exportableContents;
  }
  
  public function getExportableContents()
  {
    return $this->exportableContents;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(GoogleCloudAiplatformV1ModelExportFormat::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelExportFormat');

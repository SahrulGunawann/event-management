<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainImportIssueModelRequest extends \Google\Model
{
  
  public $createNewModel;
  protected $gcsSourceType = GoogleCloudContactcenterinsightsV1mainImportIssueModelRequestGcsSource::class;
  protected $gcsSourceDataType = '';
  
  public $parent;

  
  public function setCreateNewModel($createNewModel)
  {
    $this->createNewModel = $createNewModel;
  }
  
  public function getCreateNewModel()
  {
    return $this->createNewModel;
  }
  
  public function setGcsSource(GoogleCloudContactcenterinsightsV1mainImportIssueModelRequestGcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainImportIssueModelRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainImportIssueModelRequest');

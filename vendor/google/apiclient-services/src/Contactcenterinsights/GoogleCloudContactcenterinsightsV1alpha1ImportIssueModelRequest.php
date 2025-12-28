<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1ImportIssueModelRequest extends \Google\Model
{
  
  public $createNewModel;
  protected $gcsSourceType = GoogleCloudContactcenterinsightsV1alpha1ImportIssueModelRequestGcsSource::class;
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
  
  public function setGcsSource(GoogleCloudContactcenterinsightsV1alpha1ImportIssueModelRequestGcsSource $gcsSource)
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


class_alias(GoogleCloudContactcenterinsightsV1alpha1ImportIssueModelRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1ImportIssueModelRequest');

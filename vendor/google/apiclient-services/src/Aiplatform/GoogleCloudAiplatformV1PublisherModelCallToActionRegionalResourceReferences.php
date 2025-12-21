<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PublisherModelCallToActionRegionalResourceReferences extends \Google\Model
{
  
  public $colabNotebookDisabled;
  protected $referencesType = GoogleCloudAiplatformV1PublisherModelResourceReference::class;
  protected $referencesDataType = 'map';
  
  public $resourceDescription;
  
  public $resourceTitle;
  
  public $resourceUseCase;
  
  public $supportsWorkbench;
  
  public $title;

  
  public function setColabNotebookDisabled($colabNotebookDisabled)
  {
    $this->colabNotebookDisabled = $colabNotebookDisabled;
  }
  
  public function getColabNotebookDisabled()
  {
    return $this->colabNotebookDisabled;
  }
  
  public function setReferences($references)
  {
    $this->references = $references;
  }
  
  public function getReferences()
  {
    return $this->references;
  }
  
  public function setResourceDescription($resourceDescription)
  {
    $this->resourceDescription = $resourceDescription;
  }
  
  public function getResourceDescription()
  {
    return $this->resourceDescription;
  }
  
  public function setResourceTitle($resourceTitle)
  {
    $this->resourceTitle = $resourceTitle;
  }
  
  public function getResourceTitle()
  {
    return $this->resourceTitle;
  }
  
  public function setResourceUseCase($resourceUseCase)
  {
    $this->resourceUseCase = $resourceUseCase;
  }
  
  public function getResourceUseCase()
  {
    return $this->resourceUseCase;
  }
  
  public function setSupportsWorkbench($supportsWorkbench)
  {
    $this->supportsWorkbench = $supportsWorkbench;
  }
  
  public function getSupportsWorkbench()
  {
    return $this->supportsWorkbench;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleCloudAiplatformV1PublisherModelCallToActionRegionalResourceReferences::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PublisherModelCallToActionRegionalResourceReferences');

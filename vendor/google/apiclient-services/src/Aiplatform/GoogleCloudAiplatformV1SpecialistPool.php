<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SpecialistPool extends \Google\Collection
{
  protected $collection_key = 'specialistWorkerEmails';
  
  public $displayName;
  
  public $name;
  
  public $pendingDataLabelingJobs;
  
  public $specialistManagerEmails;
  
  public $specialistManagersCount;
  
  public $specialistWorkerEmails;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPendingDataLabelingJobs($pendingDataLabelingJobs)
  {
    $this->pendingDataLabelingJobs = $pendingDataLabelingJobs;
  }
  
  public function getPendingDataLabelingJobs()
  {
    return $this->pendingDataLabelingJobs;
  }
  
  public function setSpecialistManagerEmails($specialistManagerEmails)
  {
    $this->specialistManagerEmails = $specialistManagerEmails;
  }
  
  public function getSpecialistManagerEmails()
  {
    return $this->specialistManagerEmails;
  }
  
  public function setSpecialistManagersCount($specialistManagersCount)
  {
    $this->specialistManagersCount = $specialistManagersCount;
  }
  
  public function getSpecialistManagersCount()
  {
    return $this->specialistManagersCount;
  }
  
  public function setSpecialistWorkerEmails($specialistWorkerEmails)
  {
    $this->specialistWorkerEmails = $specialistWorkerEmails;
  }
  
  public function getSpecialistWorkerEmails()
  {
    return $this->specialistWorkerEmails;
  }
}


class_alias(GoogleCloudAiplatformV1SpecialistPool::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SpecialistPool');

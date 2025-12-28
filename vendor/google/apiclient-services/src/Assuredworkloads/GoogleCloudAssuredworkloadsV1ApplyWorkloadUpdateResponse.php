<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1ApplyWorkloadUpdateResponse extends \Google\Model
{
  protected $appliedUpdateType = GoogleCloudAssuredworkloadsV1WorkloadUpdate::class;
  protected $appliedUpdateDataType = '';

  
  public function setAppliedUpdate(GoogleCloudAssuredworkloadsV1WorkloadUpdate $appliedUpdate)
  {
    $this->appliedUpdate = $appliedUpdate;
  }
  
  public function getAppliedUpdate()
  {
    return $this->appliedUpdate;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1ApplyWorkloadUpdateResponse::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1ApplyWorkloadUpdateResponse');

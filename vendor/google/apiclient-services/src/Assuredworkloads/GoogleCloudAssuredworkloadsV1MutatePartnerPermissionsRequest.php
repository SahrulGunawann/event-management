<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1MutatePartnerPermissionsRequest extends \Google\Model
{
  
  public $etag;
  protected $partnerPermissionsType = GoogleCloudAssuredworkloadsV1WorkloadPartnerPermissions::class;
  protected $partnerPermissionsDataType = '';
  
  public $updateMask;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setPartnerPermissions(GoogleCloudAssuredworkloadsV1WorkloadPartnerPermissions $partnerPermissions)
  {
    $this->partnerPermissions = $partnerPermissions;
  }
  
  public function getPartnerPermissions()
  {
    return $this->partnerPermissions;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1MutatePartnerPermissionsRequest::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1MutatePartnerPermissionsRequest');

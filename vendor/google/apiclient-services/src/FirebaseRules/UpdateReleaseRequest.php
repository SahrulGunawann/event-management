<?php


namespace Google\Service\FirebaseRules;

class UpdateReleaseRequest extends \Google\Model
{
  protected $releaseType = Release::class;
  protected $releaseDataType = '';
  
  public $updateMask;

  
  public function setRelease(Release $release)
  {
    $this->release = $release;
  }
  
  public function getRelease()
  {
    return $this->release;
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


class_alias(UpdateReleaseRequest::class, 'Google_Service_FirebaseRules_UpdateReleaseRequest');

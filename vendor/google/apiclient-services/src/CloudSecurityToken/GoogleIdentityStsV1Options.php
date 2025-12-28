<?php


namespace Google\Service\CloudSecurityToken;

class GoogleIdentityStsV1Options extends \Google\Model
{
  protected $accessBoundaryType = GoogleIdentityStsV1AccessBoundary::class;
  protected $accessBoundaryDataType = '';
  
  public $bindCertFingerprint;
  
  public $userProject;

  
  public function setAccessBoundary(GoogleIdentityStsV1AccessBoundary $accessBoundary)
  {
    $this->accessBoundary = $accessBoundary;
  }
  
  public function getAccessBoundary()
  {
    return $this->accessBoundary;
  }
  
  public function setBindCertFingerprint($bindCertFingerprint)
  {
    $this->bindCertFingerprint = $bindCertFingerprint;
  }
  
  public function getBindCertFingerprint()
  {
    return $this->bindCertFingerprint;
  }
  
  public function setUserProject($userProject)
  {
    $this->userProject = $userProject;
  }
  
  public function getUserProject()
  {
    return $this->userProject;
  }
}


class_alias(GoogleIdentityStsV1Options::class, 'Google_Service_CloudSecurityToken_GoogleIdentityStsV1Options');

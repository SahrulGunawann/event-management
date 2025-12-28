<?php


namespace Google\Service\CloudSecurityToken;

class GoogleIdentityStsV1betaOptions extends \Google\Model
{
  protected $accessBoundaryType = GoogleIdentityStsV1betaAccessBoundary::class;
  protected $accessBoundaryDataType = '';
  
  public $userProject;

  
  public function setAccessBoundary(GoogleIdentityStsV1betaAccessBoundary $accessBoundary)
  {
    $this->accessBoundary = $accessBoundary;
  }
  
  public function getAccessBoundary()
  {
    return $this->accessBoundary;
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


class_alias(GoogleIdentityStsV1betaOptions::class, 'Google_Service_CloudSecurityToken_GoogleIdentityStsV1betaOptions');

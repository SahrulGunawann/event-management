<?php


namespace Google\Service\IdentityToolkit;

class IdentitytoolkitRelyingpartySetProjectConfigResponse extends \Google\Model
{
  
  public $projectId;

  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(IdentitytoolkitRelyingpartySetProjectConfigResponse::class, 'Google_Service_IdentityToolkit_IdentitytoolkitRelyingpartySetProjectConfigResponse');

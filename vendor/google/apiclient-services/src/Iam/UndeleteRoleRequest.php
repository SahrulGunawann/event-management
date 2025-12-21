<?php


namespace Google\Service\Iam;

class UndeleteRoleRequest extends \Google\Model
{
  
  public $etag;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
}


class_alias(UndeleteRoleRequest::class, 'Google_Service_Iam_UndeleteRoleRequest');

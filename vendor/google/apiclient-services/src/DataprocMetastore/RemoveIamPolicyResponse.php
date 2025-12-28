<?php


namespace Google\Service\DataprocMetastore;

class RemoveIamPolicyResponse extends \Google\Model
{
  
  public $success;

  
  public function setSuccess($success)
  {
    $this->success = $success;
  }
  
  public function getSuccess()
  {
    return $this->success;
  }
}


class_alias(RemoveIamPolicyResponse::class, 'Google_Service_DataprocMetastore_RemoveIamPolicyResponse');

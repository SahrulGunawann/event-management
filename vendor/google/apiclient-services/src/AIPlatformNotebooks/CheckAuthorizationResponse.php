<?php


namespace Google\Service\AIPlatformNotebooks;

class CheckAuthorizationResponse extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "oauthUri" => "oauth_uri",
  ];
  
  public $createTime;
  
  public $oauthUri;
  
  public $success;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setOauthUri($oauthUri)
  {
    $this->oauthUri = $oauthUri;
  }
  
  public function getOauthUri()
  {
    return $this->oauthUri;
  }
  
  public function setSuccess($success)
  {
    $this->success = $success;
  }
  
  public function getSuccess()
  {
    return $this->success;
  }
}


class_alias(CheckAuthorizationResponse::class, 'Google_Service_AIPlatformNotebooks_CheckAuthorizationResponse');

<?php


namespace Google\Service\Walletobjects;

class AppLinkDataAppLinkInfoAppTarget extends \Google\Model
{
  
  public $packageName;
  protected $targetUriType = Uri::class;
  protected $targetUriDataType = '';

  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setTargetUri(Uri $targetUri)
  {
    $this->targetUri = $targetUri;
  }
  
  public function getTargetUri()
  {
    return $this->targetUri;
  }
}


class_alias(AppLinkDataAppLinkInfoAppTarget::class, 'Google_Service_Walletobjects_AppLinkDataAppLinkInfoAppTarget');

<?php


namespace Google\Service\Walletobjects;

class AppLinkDataAppLinkInfo extends \Google\Model
{
  protected $appLogoImageType = Image::class;
  protected $appLogoImageDataType = '';
  protected $appTargetType = AppLinkDataAppLinkInfoAppTarget::class;
  protected $appTargetDataType = '';
  protected $descriptionType = LocalizedString::class;
  protected $descriptionDataType = '';
  protected $titleType = LocalizedString::class;
  protected $titleDataType = '';

  
  public function setAppLogoImage(Image $appLogoImage)
  {
    $this->appLogoImage = $appLogoImage;
  }
  
  public function getAppLogoImage()
  {
    return $this->appLogoImage;
  }
  
  public function setAppTarget(AppLinkDataAppLinkInfoAppTarget $appTarget)
  {
    $this->appTarget = $appTarget;
  }
  
  public function getAppTarget()
  {
    return $this->appTarget;
  }
  
  public function setDescription(LocalizedString $description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setTitle(LocalizedString $title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(AppLinkDataAppLinkInfo::class, 'Google_Service_Walletobjects_AppLinkDataAppLinkInfo');

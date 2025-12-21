<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1Key extends \Google\Model
{
  protected $androidSettingsType = GoogleCloudRecaptchaenterpriseV1AndroidKeySettings::class;
  protected $androidSettingsDataType = '';
  
  public $createTime;
  
  public $displayName;
  protected $expressSettingsType = GoogleCloudRecaptchaenterpriseV1ExpressKeySettings::class;
  protected $expressSettingsDataType = '';
  protected $iosSettingsType = GoogleCloudRecaptchaenterpriseV1IOSKeySettings::class;
  protected $iosSettingsDataType = '';
  
  public $labels;
  
  public $name;
  protected $testingOptionsType = GoogleCloudRecaptchaenterpriseV1TestingOptions::class;
  protected $testingOptionsDataType = '';
  protected $wafSettingsType = GoogleCloudRecaptchaenterpriseV1WafSettings::class;
  protected $wafSettingsDataType = '';
  protected $webSettingsType = GoogleCloudRecaptchaenterpriseV1WebKeySettings::class;
  protected $webSettingsDataType = '';

  
  public function setAndroidSettings(GoogleCloudRecaptchaenterpriseV1AndroidKeySettings $androidSettings)
  {
    $this->androidSettings = $androidSettings;
  }
  
  public function getAndroidSettings()
  {
    return $this->androidSettings;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExpressSettings(GoogleCloudRecaptchaenterpriseV1ExpressKeySettings $expressSettings)
  {
    $this->expressSettings = $expressSettings;
  }
  
  public function getExpressSettings()
  {
    return $this->expressSettings;
  }
  
  public function setIosSettings(GoogleCloudRecaptchaenterpriseV1IOSKeySettings $iosSettings)
  {
    $this->iosSettings = $iosSettings;
  }
  
  public function getIosSettings()
  {
    return $this->iosSettings;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTestingOptions(GoogleCloudRecaptchaenterpriseV1TestingOptions $testingOptions)
  {
    $this->testingOptions = $testingOptions;
  }
  
  public function getTestingOptions()
  {
    return $this->testingOptions;
  }
  
  public function setWafSettings(GoogleCloudRecaptchaenterpriseV1WafSettings $wafSettings)
  {
    $this->wafSettings = $wafSettings;
  }
  
  public function getWafSettings()
  {
    return $this->wafSettings;
  }
  
  public function setWebSettings(GoogleCloudRecaptchaenterpriseV1WebKeySettings $webSettings)
  {
    $this->webSettings = $webSettings;
  }
  
  public function getWebSettings()
  {
    return $this->webSettings;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1Key::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1Key');

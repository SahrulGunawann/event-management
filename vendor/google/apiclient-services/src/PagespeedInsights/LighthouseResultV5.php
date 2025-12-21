<?php


namespace Google\Service\PagespeedInsights;

class LighthouseResultV5 extends \Google\Collection
{
  protected $collection_key = 'stackPacks';
  protected $auditsType = LighthouseAuditResultV5::class;
  protected $auditsDataType = 'map';
  protected $categoriesType = Categories::class;
  protected $categoriesDataType = '';
  protected $categoryGroupsType = CategoryGroupV5::class;
  protected $categoryGroupsDataType = 'map';
  protected $configSettingsType = ConfigSettings::class;
  protected $configSettingsDataType = '';
  protected $entitiesType = LhrEntity::class;
  protected $entitiesDataType = 'array';
  protected $environmentType = Environment::class;
  protected $environmentDataType = '';
  
  public $fetchTime;
  
  public $finalDisplayedUrl;
  
  public $finalUrl;
  
  public $fullPageScreenshot;
  protected $i18nType = I18n::class;
  protected $i18nDataType = '';
  
  public $lighthouseVersion;
  
  public $mainDocumentUrl;
  
  public $requestedUrl;
  
  public $runWarnings;
  protected $runtimeErrorType = RuntimeError::class;
  protected $runtimeErrorDataType = '';
  protected $stackPacksType = StackPack::class;
  protected $stackPacksDataType = 'array';
  protected $timingType = Timing::class;
  protected $timingDataType = '';
  
  public $userAgent;

  
  public function setAudits($audits)
  {
    $this->audits = $audits;
  }
  
  public function getAudits()
  {
    return $this->audits;
  }
  
  public function setCategories(Categories $categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
  
  public function setCategoryGroups($categoryGroups)
  {
    $this->categoryGroups = $categoryGroups;
  }
  
  public function getCategoryGroups()
  {
    return $this->categoryGroups;
  }
  
  public function setConfigSettings(ConfigSettings $configSettings)
  {
    $this->configSettings = $configSettings;
  }
  
  public function getConfigSettings()
  {
    return $this->configSettings;
  }
  
  public function setEntities($entities)
  {
    $this->entities = $entities;
  }
  
  public function getEntities()
  {
    return $this->entities;
  }
  
  public function setEnvironment(Environment $environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setFetchTime($fetchTime)
  {
    $this->fetchTime = $fetchTime;
  }
  
  public function getFetchTime()
  {
    return $this->fetchTime;
  }
  
  public function setFinalDisplayedUrl($finalDisplayedUrl)
  {
    $this->finalDisplayedUrl = $finalDisplayedUrl;
  }
  
  public function getFinalDisplayedUrl()
  {
    return $this->finalDisplayedUrl;
  }
  
  public function setFinalUrl($finalUrl)
  {
    $this->finalUrl = $finalUrl;
  }
  
  public function getFinalUrl()
  {
    return $this->finalUrl;
  }
  
  public function setFullPageScreenshot($fullPageScreenshot)
  {
    $this->fullPageScreenshot = $fullPageScreenshot;
  }
  
  public function getFullPageScreenshot()
  {
    return $this->fullPageScreenshot;
  }
  
  public function setI18n(I18n $i18n)
  {
    $this->i18n = $i18n;
  }
  
  public function getI18n()
  {
    return $this->i18n;
  }
  
  public function setLighthouseVersion($lighthouseVersion)
  {
    $this->lighthouseVersion = $lighthouseVersion;
  }
  
  public function getLighthouseVersion()
  {
    return $this->lighthouseVersion;
  }
  
  public function setMainDocumentUrl($mainDocumentUrl)
  {
    $this->mainDocumentUrl = $mainDocumentUrl;
  }
  
  public function getMainDocumentUrl()
  {
    return $this->mainDocumentUrl;
  }
  
  public function setRequestedUrl($requestedUrl)
  {
    $this->requestedUrl = $requestedUrl;
  }
  
  public function getRequestedUrl()
  {
    return $this->requestedUrl;
  }
  
  public function setRunWarnings($runWarnings)
  {
    $this->runWarnings = $runWarnings;
  }
  
  public function getRunWarnings()
  {
    return $this->runWarnings;
  }
  
  public function setRuntimeError(RuntimeError $runtimeError)
  {
    $this->runtimeError = $runtimeError;
  }
  
  public function getRuntimeError()
  {
    return $this->runtimeError;
  }
  
  public function setStackPacks($stackPacks)
  {
    $this->stackPacks = $stackPacks;
  }
  
  public function getStackPacks()
  {
    return $this->stackPacks;
  }
  
  public function setTiming(Timing $timing)
  {
    $this->timing = $timing;
  }
  
  public function getTiming()
  {
    return $this->timing;
  }
  
  public function setUserAgent($userAgent)
  {
    $this->userAgent = $userAgent;
  }
  
  public function getUserAgent()
  {
    return $this->userAgent;
  }
}


class_alias(LighthouseResultV5::class, 'Google_Service_PagespeedInsights_LighthouseResultV5');

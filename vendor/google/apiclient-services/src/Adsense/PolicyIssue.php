<?php


namespace Google\Service\Adsense;

class PolicyIssue extends \Google\Collection
{
  
  public const ACTION_ENFORCEMENT_ACTION_UNSPECIFIED = 'ENFORCEMENT_ACTION_UNSPECIFIED';
  
  public const ACTION_WARNED = 'WARNED';
  
  public const ACTION_AD_SERVING_RESTRICTED = 'AD_SERVING_RESTRICTED';
  
  public const ACTION_AD_SERVING_DISABLED = 'AD_SERVING_DISABLED';
  
  public const ACTION_AD_SERVED_WITH_CLICK_CONFIRMATION = 'AD_SERVED_WITH_CLICK_CONFIRMATION';
  
  public const ACTION_AD_PERSONALIZATION_RESTRICTED = 'AD_PERSONALIZATION_RESTRICTED';
  
  public const ENTITY_TYPE_ENTITY_TYPE_UNSPECIFIED = 'ENTITY_TYPE_UNSPECIFIED';
  
  public const ENTITY_TYPE_SITE = 'SITE';
  
  public const ENTITY_TYPE_SITE_SECTION = 'SITE_SECTION';
  
  public const ENTITY_TYPE_PAGE = 'PAGE';
  protected $collection_key = 'policyTopics';
  
  public $action;
  
  public $adClients;
  
  public $adRequestCount;
  
  public $entityType;
  protected $firstDetectedDateType = Date::class;
  protected $firstDetectedDateDataType = '';
  protected $lastDetectedDateType = Date::class;
  protected $lastDetectedDateDataType = '';
  
  public $name;
  protected $policyTopicsType = PolicyTopic::class;
  protected $policyTopicsDataType = 'array';
  
  public $site;
  
  public $siteSection;
  
  public $uri;
  protected $warningEscalationDateType = Date::class;
  protected $warningEscalationDateDataType = '';

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setAdClients($adClients)
  {
    $this->adClients = $adClients;
  }
  
  public function getAdClients()
  {
    return $this->adClients;
  }
  
  public function setAdRequestCount($adRequestCount)
  {
    $this->adRequestCount = $adRequestCount;
  }
  
  public function getAdRequestCount()
  {
    return $this->adRequestCount;
  }
  
  public function setEntityType($entityType)
  {
    $this->entityType = $entityType;
  }
  
  public function getEntityType()
  {
    return $this->entityType;
  }
  
  public function setFirstDetectedDate(Date $firstDetectedDate)
  {
    $this->firstDetectedDate = $firstDetectedDate;
  }
  
  public function getFirstDetectedDate()
  {
    return $this->firstDetectedDate;
  }
  
  public function setLastDetectedDate(Date $lastDetectedDate)
  {
    $this->lastDetectedDate = $lastDetectedDate;
  }
  
  public function getLastDetectedDate()
  {
    return $this->lastDetectedDate;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPolicyTopics($policyTopics)
  {
    $this->policyTopics = $policyTopics;
  }
  
  public function getPolicyTopics()
  {
    return $this->policyTopics;
  }
  
  public function setSite($site)
  {
    $this->site = $site;
  }
  
  public function getSite()
  {
    return $this->site;
  }
  
  public function setSiteSection($siteSection)
  {
    $this->siteSection = $siteSection;
  }
  
  public function getSiteSection()
  {
    return $this->siteSection;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setWarningEscalationDate(Date $warningEscalationDate)
  {
    $this->warningEscalationDate = $warningEscalationDate;
  }
  
  public function getWarningEscalationDate()
  {
    return $this->warningEscalationDate;
  }
}


class_alias(PolicyIssue::class, 'Google_Service_Adsense_PolicyIssue');

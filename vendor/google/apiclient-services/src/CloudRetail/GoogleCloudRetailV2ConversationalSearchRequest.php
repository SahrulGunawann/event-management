<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ConversationalSearchRequest extends \Google\Collection
{
  protected $collection_key = 'safetySettings';
  
  public $branch;
  
  public $conversationId;
  protected $conversationalFilteringSpecType = GoogleCloudRetailV2ConversationalSearchRequestConversationalFilteringSpec::class;
  protected $conversationalFilteringSpecDataType = '';
  
  public $pageCategories;
  
  public $query;
  protected $safetySettingsType = GoogleCloudRetailV2SafetySetting::class;
  protected $safetySettingsDataType = 'array';
  protected $searchParamsType = GoogleCloudRetailV2ConversationalSearchRequestSearchParams::class;
  protected $searchParamsDataType = '';
  protected $userInfoType = GoogleCloudRetailV2UserInfo::class;
  protected $userInfoDataType = '';
  
  public $userLabels;
  
  public $visitorId;

  
  public function setBranch($branch)
  {
    $this->branch = $branch;
  }
  
  public function getBranch()
  {
    return $this->branch;
  }
  
  public function setConversationId($conversationId)
  {
    $this->conversationId = $conversationId;
  }
  
  public function getConversationId()
  {
    return $this->conversationId;
  }
  
  public function setConversationalFilteringSpec(GoogleCloudRetailV2ConversationalSearchRequestConversationalFilteringSpec $conversationalFilteringSpec)
  {
    $this->conversationalFilteringSpec = $conversationalFilteringSpec;
  }
  
  public function getConversationalFilteringSpec()
  {
    return $this->conversationalFilteringSpec;
  }
  
  public function setPageCategories($pageCategories)
  {
    $this->pageCategories = $pageCategories;
  }
  
  public function getPageCategories()
  {
    return $this->pageCategories;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setSafetySettings($safetySettings)
  {
    $this->safetySettings = $safetySettings;
  }
  
  public function getSafetySettings()
  {
    return $this->safetySettings;
  }
  
  public function setSearchParams(GoogleCloudRetailV2ConversationalSearchRequestSearchParams $searchParams)
  {
    $this->searchParams = $searchParams;
  }
  
  public function getSearchParams()
  {
    return $this->searchParams;
  }
  
  public function setUserInfo(GoogleCloudRetailV2UserInfo $userInfo)
  {
    $this->userInfo = $userInfo;
  }
  
  public function getUserInfo()
  {
    return $this->userInfo;
  }
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
  
  public function setVisitorId($visitorId)
  {
    $this->visitorId = $visitorId;
  }
  
  public function getVisitorId()
  {
    return $this->visitorId;
  }
}


class_alias(GoogleCloudRetailV2ConversationalSearchRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ConversationalSearchRequest');

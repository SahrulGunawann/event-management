<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AdvancedCompleteQueryRequest extends \Google\Collection
{
  protected $collection_key = 'suggestionTypes';
  protected $boostSpecType = GoogleCloudDiscoveryengineV1AdvancedCompleteQueryRequestBoostSpec::class;
  protected $boostSpecDataType = '';
  
  public $experimentIds;
  
  public $includeTailSuggestions;
  
  public $query;
  
  public $queryModel;
  protected $suggestionTypeSpecsType = GoogleCloudDiscoveryengineV1AdvancedCompleteQueryRequestSuggestionTypeSpec::class;
  protected $suggestionTypeSpecsDataType = 'array';
  
  public $suggestionTypes;
  protected $userInfoType = GoogleCloudDiscoveryengineV1UserInfo::class;
  protected $userInfoDataType = '';
  
  public $userPseudoId;

  
  public function setBoostSpec(GoogleCloudDiscoveryengineV1AdvancedCompleteQueryRequestBoostSpec $boostSpec)
  {
    $this->boostSpec = $boostSpec;
  }
  
  public function getBoostSpec()
  {
    return $this->boostSpec;
  }
  
  public function setExperimentIds($experimentIds)
  {
    $this->experimentIds = $experimentIds;
  }
  
  public function getExperimentIds()
  {
    return $this->experimentIds;
  }
  
  public function setIncludeTailSuggestions($includeTailSuggestions)
  {
    $this->includeTailSuggestions = $includeTailSuggestions;
  }
  
  public function getIncludeTailSuggestions()
  {
    return $this->includeTailSuggestions;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setQueryModel($queryModel)
  {
    $this->queryModel = $queryModel;
  }
  
  public function getQueryModel()
  {
    return $this->queryModel;
  }
  
  public function setSuggestionTypeSpecs($suggestionTypeSpecs)
  {
    $this->suggestionTypeSpecs = $suggestionTypeSpecs;
  }
  
  public function getSuggestionTypeSpecs()
  {
    return $this->suggestionTypeSpecs;
  }
  
  public function setSuggestionTypes($suggestionTypes)
  {
    $this->suggestionTypes = $suggestionTypes;
  }
  
  public function getSuggestionTypes()
  {
    return $this->suggestionTypes;
  }
  
  public function setUserInfo(GoogleCloudDiscoveryengineV1UserInfo $userInfo)
  {
    $this->userInfo = $userInfo;
  }
  
  public function getUserInfo()
  {
    return $this->userInfo;
  }
  
  public function setUserPseudoId($userPseudoId)
  {
    $this->userPseudoId = $userPseudoId;
  }
  
  public function getUserPseudoId()
  {
    return $this->userPseudoId;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AdvancedCompleteQueryRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AdvancedCompleteQueryRequest');

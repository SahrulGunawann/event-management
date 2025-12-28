<?php


namespace Google\Service\ArtifactRegistry;

class ListRulesResponse extends \Google\Collection
{
  protected $collection_key = 'rules';
  
  public $nextPageToken;
  protected $rulesType = GoogleDevtoolsArtifactregistryV1Rule::class;
  protected $rulesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
}


class_alias(ListRulesResponse::class, 'Google_Service_ArtifactRegistry_ListRulesResponse');

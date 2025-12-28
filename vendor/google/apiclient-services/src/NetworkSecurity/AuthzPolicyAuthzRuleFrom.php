<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicyAuthzRuleFrom extends \Google\Collection
{
  protected $collection_key = 'sources';
  protected $notSourcesType = AuthzPolicyAuthzRuleFromRequestSource::class;
  protected $notSourcesDataType = 'array';
  protected $sourcesType = AuthzPolicyAuthzRuleFromRequestSource::class;
  protected $sourcesDataType = 'array';

  
  public function setNotSources($notSources)
  {
    $this->notSources = $notSources;
  }
  
  public function getNotSources()
  {
    return $this->notSources;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
}


class_alias(AuthzPolicyAuthzRuleFrom::class, 'Google_Service_NetworkSecurity_AuthzPolicyAuthzRuleFrom');

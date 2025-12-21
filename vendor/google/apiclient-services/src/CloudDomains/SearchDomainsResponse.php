<?php


namespace Google\Service\CloudDomains;

class SearchDomainsResponse extends \Google\Collection
{
  protected $collection_key = 'registerParameters';
  protected $registerParametersType = RegisterParameters::class;
  protected $registerParametersDataType = 'array';

  
  public function setRegisterParameters($registerParameters)
  {
    $this->registerParameters = $registerParameters;
  }
  
  public function getRegisterParameters()
  {
    return $this->registerParameters;
  }
}


class_alias(SearchDomainsResponse::class, 'Google_Service_CloudDomains_SearchDomainsResponse');

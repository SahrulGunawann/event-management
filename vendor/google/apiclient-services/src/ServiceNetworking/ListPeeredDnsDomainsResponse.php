<?php


namespace Google\Service\ServiceNetworking;

class ListPeeredDnsDomainsResponse extends \Google\Collection
{
  protected $collection_key = 'peeredDnsDomains';
  protected $peeredDnsDomainsType = PeeredDnsDomain::class;
  protected $peeredDnsDomainsDataType = 'array';

  
  public function setPeeredDnsDomains($peeredDnsDomains)
  {
    $this->peeredDnsDomains = $peeredDnsDomains;
  }
  
  public function getPeeredDnsDomains()
  {
    return $this->peeredDnsDomains;
  }
}


class_alias(ListPeeredDnsDomainsResponse::class, 'Google_Service_ServiceNetworking_ListPeeredDnsDomainsResponse');

<?php


namespace Google\Service\CloudDomains;

class DnsSettings extends \Google\Collection
{
  protected $collection_key = 'glueRecords';
  protected $customDnsType = CustomDns::class;
  protected $customDnsDataType = '';
  protected $glueRecordsType = GlueRecord::class;
  protected $glueRecordsDataType = 'array';
  protected $googleDomainsDnsType = GoogleDomainsDns::class;
  protected $googleDomainsDnsDataType = '';
  
  public $googleDomainsRedirectsDataAvailable;

  
  public function setCustomDns(CustomDns $customDns)
  {
    $this->customDns = $customDns;
  }
  
  public function getCustomDns()
  {
    return $this->customDns;
  }
  
  public function setGlueRecords($glueRecords)
  {
    $this->glueRecords = $glueRecords;
  }
  
  public function getGlueRecords()
  {
    return $this->glueRecords;
  }
  
  public function setGoogleDomainsDns(GoogleDomainsDns $googleDomainsDns)
  {
    $this->googleDomainsDns = $googleDomainsDns;
  }
  
  public function getGoogleDomainsDns()
  {
    return $this->googleDomainsDns;
  }
  
  public function setGoogleDomainsRedirectsDataAvailable($googleDomainsRedirectsDataAvailable)
  {
    $this->googleDomainsRedirectsDataAvailable = $googleDomainsRedirectsDataAvailable;
  }
  
  public function getGoogleDomainsRedirectsDataAvailable()
  {
    return $this->googleDomainsRedirectsDataAvailable;
  }
}


class_alias(DnsSettings::class, 'Google_Service_CloudDomains_DnsSettings');

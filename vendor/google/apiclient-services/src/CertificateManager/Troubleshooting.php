<?php


namespace Google\Service\CertificateManager;

class Troubleshooting extends \Google\Collection
{
  protected $collection_key = 'issues';
  protected $cnameType = CNAME::class;
  protected $cnameDataType = '';
  protected $ipsType = IPs::class;
  protected $ipsDataType = '';
  
  public $issues;

  
  public function setCname(CNAME $cname)
  {
    $this->cname = $cname;
  }
  
  public function getCname()
  {
    return $this->cname;
  }
  
  public function setIps(IPs $ips)
  {
    $this->ips = $ips;
  }
  
  public function getIps()
  {
    return $this->ips;
  }
  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
  }
}


class_alias(Troubleshooting::class, 'Google_Service_CertificateManager_Troubleshooting');

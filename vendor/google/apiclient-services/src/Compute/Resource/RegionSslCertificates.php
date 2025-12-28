<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\SslCertificate;
use Google\Service\Compute\SslCertificateList;


class RegionSslCertificates extends \Google\Service\Resource
{
  
  public function delete($project, $region, $sslCertificate, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'sslCertificate' => $sslCertificate];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $sslCertificate, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'sslCertificate' => $sslCertificate];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SslCertificate::class);
  }
  
  public function insert($project, $region, SslCertificate $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listRegionSslCertificates($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SslCertificateList::class);
  }
}


class_alias(RegionSslCertificates::class, 'Google_Service_Compute_Resource_RegionSslCertificates');

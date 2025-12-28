<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\SslCertificate;
use Google\Service\Compute\SslCertificateAggregatedList;
use Google\Service\Compute\SslCertificateList;


class SslCertificates extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], SslCertificateAggregatedList::class);
  }
  
  public function delete($project, $sslCertificate, $optParams = [])
  {
    $params = ['project' => $project, 'sslCertificate' => $sslCertificate];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $sslCertificate, $optParams = [])
  {
    $params = ['project' => $project, 'sslCertificate' => $sslCertificate];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SslCertificate::class);
  }
  
  public function insert($project, SslCertificate $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listSslCertificates($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SslCertificateList::class);
  }
}


class_alias(SslCertificates::class, 'Google_Service_Compute_Resource_SslCertificates');

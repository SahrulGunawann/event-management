<?php


namespace Google\Service\Appengine\Resource;

use Google\Service\Appengine\AppengineEmpty;
use Google\Service\Appengine\AuthorizedCertificate;
use Google\Service\Appengine\ListAuthorizedCertificatesResponse;


class AppsAuthorizedCertificates extends \Google\Service\Resource
{
  
  public function create($appsId, AuthorizedCertificate $postBody, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], AuthorizedCertificate::class);
  }
  
  public function delete($appsId, $authorizedCertificatesId, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'authorizedCertificatesId' => $authorizedCertificatesId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], AppengineEmpty::class);
  }
  
  public function get($appsId, $authorizedCertificatesId, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'authorizedCertificatesId' => $authorizedCertificatesId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AuthorizedCertificate::class);
  }
  
  public function listAppsAuthorizedCertificates($appsId, $optParams = [])
  {
    $params = ['appsId' => $appsId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAuthorizedCertificatesResponse::class);
  }
  
  public function patch($appsId, $authorizedCertificatesId, AuthorizedCertificate $postBody, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'authorizedCertificatesId' => $authorizedCertificatesId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], AuthorizedCertificate::class);
  }
}


class_alias(AppsAuthorizedCertificates::class, 'Google_Service_Appengine_Resource_AppsAuthorizedCertificates');

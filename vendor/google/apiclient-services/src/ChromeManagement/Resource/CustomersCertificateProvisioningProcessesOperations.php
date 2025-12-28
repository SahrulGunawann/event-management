<?php


namespace Google\Service\ChromeManagement\Resource;

use Google\Service\ChromeManagement\GoogleLongrunningOperation;


class CustomersCertificateProvisioningProcessesOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(CustomersCertificateProvisioningProcessesOperations::class, 'Google_Service_ChromeManagement_Resource_CustomersCertificateProvisioningProcessesOperations');

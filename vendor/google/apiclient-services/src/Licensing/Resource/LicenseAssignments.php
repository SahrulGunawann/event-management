<?php


namespace Google\Service\Licensing\Resource;

use Google\Service\Licensing\LicenseAssignment;
use Google\Service\Licensing\LicenseAssignmentInsert;
use Google\Service\Licensing\LicenseAssignmentList;
use Google\Service\Licensing\LicensingEmpty;


class LicenseAssignments extends \Google\Service\Resource
{
  
  public function delete($productId, $skuId, $userId, $optParams = [])
  {
    $params = ['productId' => $productId, 'skuId' => $skuId, 'userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], LicensingEmpty::class);
  }
  
  public function get($productId, $skuId, $userId, $optParams = [])
  {
    $params = ['productId' => $productId, 'skuId' => $skuId, 'userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], LicenseAssignment::class);
  }
  
  public function insert($productId, $skuId, LicenseAssignmentInsert $postBody, $optParams = [])
  {
    $params = ['productId' => $productId, 'skuId' => $skuId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LicenseAssignment::class);
  }
  
  public function listForProduct($productId, $customerId, $optParams = [])
  {
    $params = ['productId' => $productId, 'customerId' => $customerId];
    $params = array_merge($params, $optParams);
    return $this->call('listForProduct', [$params], LicenseAssignmentList::class);
  }
  
  public function listForProductAndSku($productId, $skuId, $customerId, $optParams = [])
  {
    $params = ['productId' => $productId, 'skuId' => $skuId, 'customerId' => $customerId];
    $params = array_merge($params, $optParams);
    return $this->call('listForProductAndSku', [$params], LicenseAssignmentList::class);
  }
  
  public function patch($productId, $skuId, $userId, LicenseAssignment $postBody, $optParams = [])
  {
    $params = ['productId' => $productId, 'skuId' => $skuId, 'userId' => $userId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], LicenseAssignment::class);
  }
  
  public function update($productId, $skuId, $userId, LicenseAssignment $postBody, $optParams = [])
  {
    $params = ['productId' => $productId, 'skuId' => $skuId, 'userId' => $userId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], LicenseAssignment::class);
  }
}


class_alias(LicenseAssignments::class, 'Google_Service_Licensing_Resource_LicenseAssignments');

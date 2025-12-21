<?php


namespace Google\Service\CloudSupport\Resource;

use Google\Service\CloudSupport\ListAttachmentsResponse;


class CasesAttachments extends \Google\Service\Resource
{
  
  public function listCasesAttachments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAttachmentsResponse::class);
  }
}


class_alias(CasesAttachments::class, 'Google_Service_CloudSupport_Resource_CasesAttachments');

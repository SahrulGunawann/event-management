<?php


namespace Google\Service\CloudSupport\Resource;

use Google\Service\CloudSupport\Attachment;
use Google\Service\CloudSupport\CreateAttachmentRequest;


class Attachments extends \Google\Service\Resource
{
  
  public function create($parent, CreateAttachmentRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Attachment::class);
  }
}


class_alias(Attachments::class, 'Google_Service_CloudSupport_Resource_Attachments');

<?php


namespace Google\Service\AndroidManagement\Resource;

use Google\Service\AndroidManagement\WebToken;


class EnterprisesWebTokens extends \Google\Service\Resource
{
  
  public function create($parent, WebToken $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], WebToken::class);
  }
}


class_alias(EnterprisesWebTokens::class, 'Google_Service_AndroidManagement_Resource_EnterprisesWebTokens');

<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\I18nLanguageListResponse;


class I18nLanguages extends \Google\Service\Resource
{
  
  public function listI18nLanguages($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], I18nLanguageListResponse::class);
  }
}


class_alias(I18nLanguages::class, 'Google_Service_YouTube_Resource_I18nLanguages');

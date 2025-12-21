<?php


namespace Google\Service\YouTube;

class ChannelConversionPing extends \Google\Model
{
  public const CONTEXT_subscribe = 'subscribe';
  public const CONTEXT_unsubscribe = 'unsubscribe';
  public const CONTEXT_cview = 'cview';
  
  public $context;
  
  public $conversionUrl;

  
  public function setContext($context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setConversionUrl($conversionUrl)
  {
    $this->conversionUrl = $conversionUrl;
  }
  
  public function getConversionUrl()
  {
    return $this->conversionUrl;
  }
}


class_alias(ChannelConversionPing::class, 'Google_Service_YouTube_ChannelConversionPing');

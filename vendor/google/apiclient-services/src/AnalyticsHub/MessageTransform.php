<?php


namespace Google\Service\AnalyticsHub;

class MessageTransform extends \Google\Model
{
  
  public $disabled;
  
  public $enabled;
  protected $javascriptUdfType = JavaScriptUDF::class;
  protected $javascriptUdfDataType = '';

  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setJavascriptUdf(JavaScriptUDF $javascriptUdf)
  {
    $this->javascriptUdf = $javascriptUdf;
  }
  
  public function getJavascriptUdf()
  {
    return $this->javascriptUdf;
  }
}


class_alias(MessageTransform::class, 'Google_Service_AnalyticsHub_MessageTransform');

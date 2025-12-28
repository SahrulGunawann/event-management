<?php


namespace Google\Service\FirebaseCloudMessaging;

class WebpushConfig extends \Google\Model
{
  
  public $data;
  protected $fcmOptionsType = WebpushFcmOptions::class;
  protected $fcmOptionsDataType = '';
  
  public $headers;
  
  public $notification;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setFcmOptions(WebpushFcmOptions $fcmOptions)
  {
    $this->fcmOptions = $fcmOptions;
  }
  
  public function getFcmOptions()
  {
    return $this->fcmOptions;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setNotification($notification)
  {
    $this->notification = $notification;
  }
  
  public function getNotification()
  {
    return $this->notification;
  }
}


class_alias(WebpushConfig::class, 'Google_Service_FirebaseCloudMessaging_WebpushConfig');

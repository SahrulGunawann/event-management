<?php


namespace Google\Service\FirebaseCloudMessaging;

class Message extends \Google\Model
{
  protected $androidType = AndroidConfig::class;
  protected $androidDataType = '';
  protected $apnsType = ApnsConfig::class;
  protected $apnsDataType = '';
  
  public $condition;
  
  public $data;
  protected $fcmOptionsType = FcmOptions::class;
  protected $fcmOptionsDataType = '';
  
  public $name;
  protected $notificationType = Notification::class;
  protected $notificationDataType = '';
  
  public $token;
  
  public $topic;
  protected $webpushType = WebpushConfig::class;
  protected $webpushDataType = '';

  
  public function setAndroid(AndroidConfig $android)
  {
    $this->android = $android;
  }
  
  public function getAndroid()
  {
    return $this->android;
  }
  
  public function setApns(ApnsConfig $apns)
  {
    $this->apns = $apns;
  }
  
  public function getApns()
  {
    return $this->apns;
  }
  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setFcmOptions(FcmOptions $fcmOptions)
  {
    $this->fcmOptions = $fcmOptions;
  }
  
  public function getFcmOptions()
  {
    return $this->fcmOptions;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotification(Notification $notification)
  {
    $this->notification = $notification;
  }
  
  public function getNotification()
  {
    return $this->notification;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
  
  public function setTopic($topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
  
  public function setWebpush(WebpushConfig $webpush)
  {
    $this->webpush = $webpush;
  }
  
  public function getWebpush()
  {
    return $this->webpush;
  }
}


class_alias(Message::class, 'Google_Service_FirebaseCloudMessaging_Message');

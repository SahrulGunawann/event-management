<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1FeedbackReport extends \Google\Model
{
  
  public $createTime;
  
  public $firebaseConsoleUri;
  
  public $name;
  
  public $screenshotUri;
  
  public $tester;
  
  public $text;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFirebaseConsoleUri($firebaseConsoleUri)
  {
    $this->firebaseConsoleUri = $firebaseConsoleUri;
  }
  
  public function getFirebaseConsoleUri()
  {
    return $this->firebaseConsoleUri;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setScreenshotUri($screenshotUri)
  {
    $this->screenshotUri = $screenshotUri;
  }
  
  public function getScreenshotUri()
  {
    return $this->screenshotUri;
  }
  
  public function setTester($tester)
  {
    $this->tester = $tester;
  }
  
  public function getTester()
  {
    return $this->tester;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleFirebaseAppdistroV1FeedbackReport::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1FeedbackReport');

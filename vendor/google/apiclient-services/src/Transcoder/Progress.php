<?php


namespace Google\Service\Transcoder;

class Progress extends \Google\Model
{
  public $analyzed;
  public $encoded;
  public $notified;
  public $uploaded;

  public function setAnalyzed($analyzed)
  {
    $this->analyzed = $analyzed;
  }
  public function getAnalyzed()
  {
    return $this->analyzed;
  }
  public function setEncoded($encoded)
  {
    $this->encoded = $encoded;
  }
  public function getEncoded()
  {
    return $this->encoded;
  }
  public function setNotified($notified)
  {
    $this->notified = $notified;
  }
  public function getNotified()
  {
    return $this->notified;
  }
  public function setUploaded($uploaded)
  {
    $this->uploaded = $uploaded;
  }
  public function getUploaded()
  {
    return $this->uploaded;
  }
}


class_alias(Progress::class, 'Google_Service_Transcoder_Progress');

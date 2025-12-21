<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1TextPayload extends \Google\Model
{
  
  public $textContent;

  
  public function setTextContent($textContent)
  {
    $this->textContent = $textContent;
  }
  
  public function getTextContent()
  {
    return $this->textContent;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1TextPayload::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1TextPayload');

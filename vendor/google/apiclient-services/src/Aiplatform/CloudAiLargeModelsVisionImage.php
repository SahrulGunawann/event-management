<?php


namespace Google\Service\Aiplatform;

class CloudAiLargeModelsVisionImage extends \Google\Model
{
  
  public $encoding;
  
  public $generationSeed;
  
  public $image;
  protected $imageRaiScoresType = CloudAiLargeModelsVisionImageRAIScores::class;
  protected $imageRaiScoresDataType = '';
  protected $imageSizeType = CloudAiLargeModelsVisionImageImageSize::class;
  protected $imageSizeDataType = '';
  protected $raiInfoType = CloudAiLargeModelsVisionRaiInfo::class;
  protected $raiInfoDataType = '';
  protected $semanticFilterResponseType = CloudAiLargeModelsVisionSemanticFilterResponse::class;
  protected $semanticFilterResponseDataType = '';
  
  public $text;
  
  public $uri;

  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setGenerationSeed($generationSeed)
  {
    $this->generationSeed = $generationSeed;
  }
  
  public function getGenerationSeed()
  {
    return $this->generationSeed;
  }
  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setImageRaiScores(CloudAiLargeModelsVisionImageRAIScores $imageRaiScores)
  {
    $this->imageRaiScores = $imageRaiScores;
  }
  
  public function getImageRaiScores()
  {
    return $this->imageRaiScores;
  }
  
  public function setImageSize(CloudAiLargeModelsVisionImageImageSize $imageSize)
  {
    $this->imageSize = $imageSize;
  }
  
  public function getImageSize()
  {
    return $this->imageSize;
  }
  
  public function setRaiInfo(CloudAiLargeModelsVisionRaiInfo $raiInfo)
  {
    $this->raiInfo = $raiInfo;
  }
  
  public function getRaiInfo()
  {
    return $this->raiInfo;
  }
  
  public function setSemanticFilterResponse(CloudAiLargeModelsVisionSemanticFilterResponse $semanticFilterResponse)
  {
    $this->semanticFilterResponse = $semanticFilterResponse;
  }
  
  public function getSemanticFilterResponse()
  {
    return $this->semanticFilterResponse;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(CloudAiLargeModelsVisionImage::class, 'Google_Service_Aiplatform_CloudAiLargeModelsVisionImage');

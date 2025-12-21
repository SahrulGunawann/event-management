<?php


namespace Google\Service\Eventarc;

class GoogleCloudEventarcV1PipelineMessagePayloadFormat extends \Google\Model
{
  protected $avroType = GoogleCloudEventarcV1PipelineMessagePayloadFormatAvroFormat::class;
  protected $avroDataType = '';
  protected $jsonType = GoogleCloudEventarcV1PipelineMessagePayloadFormatJsonFormat::class;
  protected $jsonDataType = '';
  protected $protobufType = GoogleCloudEventarcV1PipelineMessagePayloadFormatProtobufFormat::class;
  protected $protobufDataType = '';

  
  public function setAvro(GoogleCloudEventarcV1PipelineMessagePayloadFormatAvroFormat $avro)
  {
    $this->avro = $avro;
  }
  
  public function getAvro()
  {
    return $this->avro;
  }
  
  public function setJson(GoogleCloudEventarcV1PipelineMessagePayloadFormatJsonFormat $json)
  {
    $this->json = $json;
  }
  
  public function getJson()
  {
    return $this->json;
  }
  
  public function setProtobuf(GoogleCloudEventarcV1PipelineMessagePayloadFormatProtobufFormat $protobuf)
  {
    $this->protobuf = $protobuf;
  }
  
  public function getProtobuf()
  {
    return $this->protobuf;
  }
}


class_alias(GoogleCloudEventarcV1PipelineMessagePayloadFormat::class, 'Google_Service_Eventarc_GoogleCloudEventarcV1PipelineMessagePayloadFormat');

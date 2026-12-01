<?php

/**
 * 商户业务开通修改 - 示例
 *
 * @author sdk-generator
 * @Description
 */
namespace BsPayDemo;

// 1. 资源及配置加载
require_once dirname(__FILE__) . "/loader.php";
require_once  dirname(__FILE__). "/../BsPaySdk/request/V2MerchantBusiModifyRequest.php";

use BsPaySdk\core\BsPayClient;
use BsPaySdk\request\V2MerchantBusiModifyRequest;

// 2.组装请求参数
$request = new V2MerchantBusiModifyRequest();
// 请求流水号
$request->setReqSeqId(date("YmdHis").mt_rand());
// 请求日期
$request->setReqDate(date("Ymd"));
// 汇付客户Id
$request->setHuifuId("6666000103668046");
// *协议信息实体*jsonObject字符串；[签约协议材料说明](https://cloudpnrcdn.oss-cn-shanghai.aliyuncs.com/opps/api/prod/download_file/kyc/KYC-%E5%95%86%E6%88%B7%E5%90%88%E5%90%8C%E7%AD%BE%E7%BA%A6%E8%A7%84%E5%88%99.xlsx)&lt;br/&gt;若未签署过协议的情况下，调用该接口时必填；&lt;br/&gt;若已签署过纸质或电子协议下，调用该接口时必填，且只可以选择纸质或电子协议；&lt;br/&gt;若已签署过挂网协议下，调用该接口时，选填。
$request->setAgreementInfo(getA1c34dcbE134419a8126Be7d379a5c9c());
// *线上业务类型编码*开通快捷、网银、余额支付Pro版、银行大额转账、分账比例&gt;30%、代扣必填；参见[线上业务类型编码及补充材料说明](https://cloudpnrcdn.oss-cn-shanghai.aliyuncs.com/opps/api/prod/download_file/kyc/KYC-%E7%BA%BF%E4%B8%8A%E4%B8%9A%E5%8A%A1%E7%B1%BB%E5%9E%8B%E7%BC%96%E7%A0%81%E5%8F%8A%E8%A1%A5%E5%85%85%E6%9D%90%E6%96%99%E8%AF%B4%E6%98%8E.xlsx)；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：H7999AL&lt;/font&gt;
// $request->setOnlineBusiType("test");
// 签约人jsonObject字符串；agreement_info中选择电子签约时必填；个人商户填本人信息。
// $request->setSignUserInfo(getA69cb1a9D7934d06Ab19E79dfffbf85e());
// 代扣场景withhold_flag开通需填写 1:权益投流(订阅),2:非权益投流(订阅),3:保险缴纳,4:道路通行费(ETC),5:公共事业(水电煤)缴费,6:物业缴费
// $request->setWithholdPayScene("test");

// 设置非必填字段
$extendInfoMap = getExtendInfos();
$request->setExtendInfo($extendInfoMap);

// 3. 发起API调用
$client = new BsPayClient();
$result = $client->postRequest($request);
$respData = $result->getRspDatas();
if (!$result || $result->isError()) {  //失败处理
    var_dump($result -> getErrorInfo());
} else {    //成功处理
    var_dump($result);
}

/**
 * 非必填字段
 *
 */
function getExtendInfos() {
    // 设置非必填字段
    $extendInfoMap = array();
    // 微信支付宝商户简称
    $extendInfoMap["short_name"]= "";
    // 是否交易手续费外扣
    $extendInfoMap["out_fee_flag"]= "2";
    // 交易手续费外扣汇付ID
    $extendInfoMap["out_fee_huifuid"]= "";
    // 交易手续费外扣时的账户类型
    $extendInfoMap["out_fee_acct_type"]= "";
    // 是否开通网银
    $extendInfoMap["online_flag"]= "";
    // 是否开通快捷
    $extendInfoMap["quick_flag"]= "";
    // 是否开通代扣
    $extendInfoMap["withhold_flag"]= "";
    // 延迟入账开关
    $extendInfoMap["delay_flag"]= "Y";
    // 开通支付宝预授权
    $extendInfoMap["alipay_pre_auth_flag"]= "Y";
    // 开通微信预授权
    // $extendInfoMap["wechatpay_pre_auth_flag"]= "";
    // 商户业务类型
    // $extendInfoMap["mer_bus_type"]= "";
    // 线上费率配置
    // $extendInfoMap["online_fee_conf_list"]= get588212ec44524cb59ce488958782c0b5();
    // 支付宝配置对象
    $extendInfoMap["ali_conf_list"]= getC337a9a39c00453aB9a94d4284472739();
    // 微信配置对象
    $extendInfoMap["wx_conf_list"]= get5dc568b47c1b41158b35B8b15c0734fb();
    // 银联二维码配置对象
    $extendInfoMap["union_conf_list"]= get783a8666Efe1404681630a0c2cc7fa97();
    // 银行卡支付配置信息
    $extendInfoMap["bank_card_conf"]= get5940c05fF8a448c0Af7e5bef6522798f();
    // *余额支付配置对象*
    $extendInfoMap["balance_pay_config"]= getBfc6094c3a0343b3A5ffE9d6bbf3937d();
    // 补贴支付
    $extendInfoMap["combine_pay_config"]= getE78af34eF5b5465fB0c65c0c16ea4e9d();
    // 线上手续费承担方配置
    // $extendInfoMap["online_pay_fee_conf_list"]= get5118dd1cE02b4e408664Ab5498a003ff();
    // 全域资金管理配置(华通银行)
    // $extendInfoMap["out_order_funds_config"]= get80eb6f55B83a428dAb76629c1d6e4cd8();
    // 异步消息接收地址
    $extendInfoMap["async_return_url"]= "http://callback.example.com/sspm/testVirgo";
    // 业务开通结果异步消息接收地址
    $extendInfoMap["busi_async_return_url"]= "";
    // 交易异步应答地址
    $extendInfoMap["recon_resp_addr"]= "http://callback.example.com/sspm/testVirgo";
    // *运营媒介*
    // $extendInfoMap["online_media_info_list"]= get49fcd9c3F9b94b87B3a1B5151b5f3806();
    // *补充文件信息*
    // $extendInfoMap["extended_material_list"]= get90fe81beFffa425f9900780abd2b7d6e();
    // 商户开通强制延迟标记
    // $extendInfoMap["forced_delay_flag"]= "";
    // 微信直连配置对象
    // $extendInfoMap["wx_zl_conf"]= get1e1c95b3Ea45423c887dFa88ab799293();
    // 支付宝直连配置对象
    // $extendInfoMap["ali_zl_conf"]= get9522595eA80e4028Af24976f865d4f4a();
    // 开户费用值(元)
    // $extendInfoMap["enter_fee"]= "";
    // 开户费用类型
    // $extendInfoMap["enter_fee_flag"]= "";
    // 是否开通在线退款
    // $extendInfoMap["online_refund"]= "";
    // 是否支持平台退款
    // $extendInfoMap["platform_refund"]= "";
    // 是否支持撤销
    // $extendInfoMap["support_revoke"]= "";
    // 分账配置信息
    // $extendInfoMap["split_conf_info"]= get88a5c6cf765647ebB990D9c38cad84f4();
    // 银联线上收银台
    // $extendInfoMap["uni_app_payment_config"]= get2ec9b470Dc304f2d87e23f7361dec0e3();
    // 资金归集开通标记
    // $extendInfoMap["fund_collection_flag"]= "";
    // 代发配置
    // $extendInfoMap["surrogate_config_list"]= get1b63be86018f48df9c0587c62ea0ce51();
    // 大额支付配置
    // $extendInfoMap["large_amt_pay_config"]= get9e01d033910d42e992d65f2a84f032db();
    // 统一收银台开关
    // $extendInfoMap["half_pay_host_flag"]= "";
    // 代发复核配置
    // $extendInfoMap["agent_recheck_config"]= get56845c6d0314448bA33a98ac93f6bbbd();
    // 商户开通网银充值开关
    // $extendInfoMap["online_recharge_flag"]= "";
    // 是否开通垫资退款
    // $extendInfoMap["refund_mend_open_flag"]= "";
    // 捷行付配置
    // $extendInfoMap["jxf_conf_info"]= get2d34db1c19004577B08cD2f6ce30cf84();
    // 合单支付配置信息
    // $extendInfoMap["merge_pay_config_info"]= getAcb53ea3D02b4136Ab428e46c66fcd30();
    // 是否开通账单支付
    // $extendInfoMap["bill_payment_flag"]= "";
    // 交易应答返回推送系统号
    // $extendInfoMap["recon_resp_sys_id"]= "";
    // 抖音配置对象对象
    // $extendInfoMap["dy_conf_list"]= get7913e0cc213b4874A73e9d4a31f44ea0();
    return $extendInfoMap;
}

function getA1c34dcbE134419a8126Be7d379a5c9c() {
    $dto = array();
    // *协议类型*
    $dto["agreement_type"] = "0";
    // *挂网协议地址*挂网协议必填；**必须按示例值填写**，&lt;font color&#x3D;&quot;green&quot;&gt;示例值：https://cloudpnrcdn.oss-cn-shanghai.aliyuncs.com/opps/api/prod/download_file/PaymentServiceAgreement.htm&lt;/font&gt;；
    // $dto["agreement_url"] = "test";
    // 纸质协议开始日期
    $dto["agree_begin_date"] = "20200325";
    // 纸质协议结束日期
    $dto["agree_end_date"] = "20400325";
    // 电子协议签约短信发送标识
    // $dto["message_send_type"] = "";
    // 电子协议异步通知地址
    // $dto["agreement_async_return_url"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get588212ec44524cb59ce488958782c0b5() {
    $dto = array();
    // 业务类型
    // $dto["fee_type"] = "";
    // 银行编码
    // $dto["bank_id"] = "";
    // 借贷标志
    // $dto["dc_flag"] = "";
    // 手续费（固定/元）
    // $dto["fix_amt"] = "";
    // 费率（%）
    // $dto["fee_rate"] = "";
    // 银行名称
    // $dto["bank_name"] = "";
    // 银行中文简称
    // $dto["bank_short_chn"] = "";
    // 费率状态
    // $dto["stat_flag"] = "";
    // 手续费最小值（元）
    // $dto["fee_min_amt"] = "";
    // 代扣手续费计费模式
    // $dto["fee_formula_type"] = "";

    $dtoList = array();
    array_push($dtoList, $dto);
    return json_encode($dtoList,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get8052345217414b4aAdd90fe545f5bf2f() {
    $dto = array();
    // 联系人身份证号码
    // $dto["id_card_number"] = "test";
    // 联系人姓名
    // $dto["name"] = "";
    // 联系人手机号
    // $dto["mobile"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function getBd11177234f0440f8db3A66444c74375() {
    $dto = array();
    // 证件持有人类型
    // $dto["legal_type"] = "";
    // 证件类型
    // $dto["card_type"] = "";
    // 姓名
    // $dto["person_name"] = "";
    // 证件号码
    // $dto["card_no"] = "";
    // 证件生效时间
    // $dto["effect_time"] = "";
    // 证件过期时间
    // $dto["expire_time"] = "";
    // 证件正面照
    // $dto["card_front_img"] = "";
    // 证件反面照
    // $dto["card_back_img"] = "";
    // 授权函照片
    // $dto["auth_letter_img"] = "";
    // 是否为受益人
    // $dto["is_benefit_person"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get0dbb710bC8764f30A5aa5cbde9357cfa() {
    $dto = array();
    // 是否金融机构
    // $dto["finance_institution_flag"] = "";
    // 金融机构类型
    // $dto["finance_type"] = "";
    // 证书类型
    // $dto["cert_type"] = "";
    // 小微经营类型
    // $dto["micro_biz_type"] = "";
    // 特殊行业id
    // $dto["special_category_id"] = "";
    // 联系人信息对象
    // $dto["contact_person_info"] = get8052345217414b4aAdd90fe545f5bf2f();
    // 法人身份信息
    // $dto["legal_person_info"] = getBd11177234f0440f8db3A66444c74375();

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function getC337a9a39c00453aB9a94d4284472739() {
    $dto = array();
    // *功能开关*
    // $dto["switch_state"] = "test";
    // 手续费（%）
    $dto["fee_rate"] = "3.15";
    // 最低收取手续费（元）
    // $dto["fee_min_amt"] = "";
    // 商户经营类目
    $dto["mcc"] = "2016062900190337";
    // 支付场景
    $dto["pay_scene"] = "1";
    // 子渠道号
    $dto["pay_channel_id"] = "10000001";
    // 是否需要实名认证
    // $dto["is_check_real_name"] = "";
    // 实名认证信息
    // $dto["al_real_name_info"] = get0dbb710bC8764f30A5aa5cbde9357cfa();

    $dtoList = array();
    array_push($dtoList, $dto);
    return json_encode($dtoList,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get33f0f111Ea984d759ed7E01dd0e7c199() {
    $dto = array();
    // 联系人姓名联系人类型contact_type&#x3D;SUPER时必填。示例值：张三
    // $dto["name"] = "test";
    // 联系人手机号联系人类型contact_type&#x3D;SUPER时必填。示例值：13917364538
    // $dto["mobile"] = "test";
    // 联系人证件类型联系人类型contact_type&#x3D;SUPER时必填。&lt;br/&gt;枚举值参见《自然人证件类型》说明，示例值：00&lt;br/&gt;个体户/企业/事业单位/社会组织：可选择任一证件类型，政府机关仅支持身份证类型。
    // $dto["contact_id_doc_type"] = "test";
    // 联系人证件号码联系人类型contact_type&#x3D;SUPER时必填。示例值：320936198512035017
    // $dto["id_card_number"] = "test";
    // 联系人证件有效期开始时间联系人类型contact_type&#x3D;SUPER时必填&lt;br/&gt;格式：yyyy-MM-dd；示例值：2019-06-06
    // $dto["contact_period_begin"] = "test";
    // 联系人证件有效期结束时间联系人类型contact_type&#x3D;SUPER时必填&lt;br/&gt;格式：yyyy-MM-dd；示例值：2029-06-06&lt;br/&gt;结束时间大于开始时间;若证件有效期为长期，请填写：长期
    // $dto["contact_period_end"] = "test";
    // 是否金融机构
    // $dto["finance_institution_flag"] = "";
    // 金融机构类型
    // $dto["finance_type"] = "";
    // 证书类型
    // $dto["cert_type"] = "";
    // 小微经营类型
    // $dto["micro_biz_type"] = "";
    // 特殊行业id
    // $dto["special_category_id"] = "";
    // 联系人类型
    // $dto["contact_type"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get5dc568b47c1b41158b35B8b15c0734fb() {
    $dto = array();
    // 开关状态
    // $dto["switch_state"] = "test";
    // 手续费（%）
    $dto["fee_rate"] = "2.15";
    // 最低收取手续费（元）
    // $dto["fee_min_amt"] = "";
    // 支付场景
    $dto["pay_scene"] = "10";
    // 费率规则ID
    $dto["fee_rule_id"] = "765";
    // 子渠道号
    $dto["pay_channel_id"] = "JP00001";
    // 申请服务
    $dto["service_codes"] = "";
    // 是否需要实名认证
    // $dto["is_check_real_name"] = "";
    // 实名认证信息
    // $dto["wx_real_name_info"] = get33f0f111Ea984d759ed7E01dd0e7c199();

    $dtoList = array();
    array_push($dtoList, $dto);
    return json_encode($dtoList,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get783a8666Efe1404681630a0c2cc7fa97() {
    $dto = array();
    // 银行业务手续费类型
    $dto["charge_cate_code"] = "";
    // 功能开关
    // $dto["switch_state"] = "";
    // 借记卡手续费（%）
    // $dto["debit_fee_rate"] = "";
    // 贷记卡手续费1000以上（%）
    $dto["credit_fee_rate_up"] = "6.566";
    // 贷记卡手续费1000及以下（%）
    $dto["credit_fee_rate_down"] = "1";

    $dtoList = array();
    array_push($dtoList, $dto);
    return json_encode($dtoList,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get5940c05fF8a448c0Af7e5bef6522798f() {
    $dto = array();
    // 借记卡手续费（%）
    $dto["debit_fee_rate"] = "3";
    // 贷记卡手续费（%）
    $dto["credit_fee_rate"] = "6";
    // 银行业务手续费类型
    $dto["charge_cate_code"] = "02";
    // 借记卡封顶值
    $dto["debit_fee_limit"] = "5";
    // 是否开通小额双免
    $dto["is_open_small_flag"] = "0";
    // 小额双免单笔限额(元)
    $dto["small_free_amt"] = "500";
    // 小额双免手续费（%）
    $dto["small_fee_amt"] = "1";
    // 功能开关
    // $dto["switch_state"] = "";
    // 云闪付开通状态
    // $dto["is_open_cloud_flag"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get189e7c6728a54587Abd4603ec01b36b8() {
    $dto = array();
    // *业务模式说明*请详细说明商户的业务模式，包括不限于（业务参与方、各方的权利及义务关系等）。最大500个汉字，必填&lt;br/&gt;&lt;font color&#x3D;&quot;green&quot;&gt;示例值：商户向企业采购产品，并将其展示在其电商平台上，用户注册后购买其产品，产品主要有家电、服饰、鞋帽等，用户购买产品的资金作为商户所得，商户根据订单情况进行物流配送。&lt;/font&gt;
    // $dto["busi_instruction"] = "test";
    // *资金流向说明*请详细说明商户的资金流向，包括但不限于（交易所涉及的各方账户、资金流入流出过程等）。最大500个汉字，必填&lt;br/&gt;&lt;font color&#x3D;&quot;green&quot;&gt;示例值：用户选购产品后根据订单支付给商户，商户根据结算周期，结算到对公账户。&lt;/font&gt;
    // $dto["capital_instruction"] = "test";
    // *功能开通用途说明*请详述所申请功能的原因、场景、涉及对象类型。最大500个汉字，必填&lt;br/&gt;&lt;font color&#x3D;&quot;green&quot;&gt;示例值：企业工资代发&lt;/font&gt;
    // $dto["function_instruction"] = "test";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function getBfc6094c3a0343b3A5ffE9d6bbf3937d() {
    $dto = array();
    // *业务模式*
    // $dto["balance_model"] = "test";
    // *业务情况说明*
    // $dto["description_info"] = get189e7c6728a54587Abd4603ec01b36b8();
    // 支付手续费(%)
    $dto["fee_rate"] = "2";
    // 支付固定手续费(元)
    $dto["fee_fix_amt"] = "1";
    // 功能开关
    $dto["switch_state"] = "1";
    // 交易手续费外扣时的账户类型
    // $dto["out_fee_acct_type"] = "";
    // 交易手续费外扣汇付ID
    // $dto["out_fee_huifuid"] = "";
    // 是否交易手续费外扣
    // $dto["out_fee_flag"] = "";
    // 扣费模式
    // $dto["charge_mode"] = "";
    // 余额支付模式
    // $dto["pay_mode"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function getE78af34eF5b5465fB0c65c0c16ea4e9d() {
    $dto = array();
    // 功能开关
    $dto["switch_state"] = "0";
    // 是否交易手续费外扣
    // $dto["out_fee_flag"] = "test";
    // 交易手续费外扣汇付ID
    // $dto["out_fee_huifuid"] = "test";
    // 支付手续费(%)
    $dto["fee_rate"] = "10";
    // 支付固定手续费(元)
    $dto["fee_fix_amt"] = "5";
    // 交易手续费外扣时的账户类型
    // $dto["out_fee_acct_type"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get5118dd1cE02b4e408664Ab5498a003ff() {
    $dto = array();
    // 业务类型
    // $dto["pay_type"] = "";
    // 交易手续费外扣时的账户类型
    // $dto["out_fee_acct_type"] = "";
    // 交易手续费外扣汇付ID
    // $dto["out_fee_huifuid"] = "";
    // 是否交易手续费外扣
    // $dto["out_fee_flag"] = "";
    // 功能开关
    // $dto["switch_state"] = "";

    $dtoList = array();
    array_push($dtoList, $dto);
    return json_encode($dtoList,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get05b12df2446942d18fa0F78bdd8a1441() {
    $dto = array();
    // 结算账户名
    // $dto["card_name"] = "test";
    // 银行卡号
    // $dto["card_no"] = "test";
    // 卡类型
    // $dto["card_type"] = "test";
    // 持卡人证件类型00:身份证；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：00&lt;/font&gt;；card_type为1时选填。
    // $dto["cert_type"] = "test";
    // 持卡人证件有效期（起始）card_type为1时选填；格式：yyyyMMdd，&lt;font color&#x3D;&quot;green&quot;&gt;示例值：20210830&lt;/font&gt;；&lt;br/&gt;若填写cert_no，cert_validity_type，cert_type需同时填写。
    // $dto["cert_begin_date"] = "test";
    // 持卡人证件有效期（截止）cert_validity_type变更为0时必填，格式：yyyyMMdd；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：20210830&lt;/font&gt;
    // $dto["cert_end_date"] = "test";
    // 持卡人证件号码card_type为1时选填；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：310112200001018888&lt;/font&gt;；
    // $dto["cert_no"] = "test";
    // 银行卡绑定手机号
    // $dto["mp"] = "test";
    // 银行所在省
    // $dto["prov_id"] = "";
    // 银行所在市
    // $dto["area_id"] = "";
    // 银行编码
    // $dto["bank_code"] = "";
    // 支行联行号
    // $dto["branch_code"] = "";
    // 支行名称
    // $dto["branch_name"] = "";
    // 持卡人证件有效期类型
    // $dto["cert_validity_type"] = "";
    // 开户许可证核准号
    // $dto["open_licence_no"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get5d330cae51f64144Bc0fCab93aab34d9() {
    $dto = array();
    // 开户手续费(元)
    // $dto["fee_fix_amt"] = "test";
    // 开户手续费外扣时的账户类型01-基本户，02-现金户，05-充值户，09-营销户，不填默认01；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：01&lt;/font&gt;&lt;br/&gt;注：fee_fix_amt：开户手续费大于0时必填
    // $dto["out_fee_acct_type"] = "test";
    // 开户手续费外扣汇付ID开通手续费外扣业务时必填；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：6666000109812123&lt;/font&gt;&lt;br/&gt;注：fee_fix_amt：开户手续费大于0时必填
    // $dto["out_fee_huifuid"] = "test";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get80eb6f55B83a428dAb76629c1d6e4cd8() {
    $dto = array();
    // 功能开关
    // $dto["switch_state"] = "test";
    // 自动入账开关
    // $dto["out_order_auto_acct_flag"] = "test";
    // 全渠道资金管理补充材料涉及文件类型：F504-全渠道资金管理补充材料；&lt;br/&gt;&lt;font color&#x3D;&quot;green&quot;&gt;示例值：57cc7f00-600a-33ab-b614-6221bbf2e529&lt;/font&gt;
    // $dto["other_payment_institutions_pic"] = "test";
    // 支付手续费(%)
    // $dto["fee_rate"] = "";
    // 手续费最小值(元)
    // $dto["fee_min_amt"] = "";
    // 交易手续费外扣时的账户类型
    // $dto["out_fee_acct_type"] = "";
    // 交易手续费外扣标记
    // $dto["out_fee_flag"] = "";
    // 交易手续费外扣汇付ID
    // $dto["out_fee_huifuid"] = "";
    // 全域资金开户使用的银行卡信息
    // $dto["out_order_acct_card"] = get05b12df2446942d18fa0F78bdd8a1441();
    // 全域资金开户手续费
    // $dto["out_order_acct_open_fees"] = get5d330cae51f64144Bc0fCab93aab34d9();
    // 全域支付业务模式
    // $dto["business_model"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get49fcd9c3F9b94b87B3a1B5151b5f3806() {
    $dto = array();
    // *运营媒介类型*
    // $dto["media_type"] = "test";
    // *媒介名称*PC网站域名／APP名称／小程序名称／公众号名称；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：汇付服务&lt;/font&gt;&lt;br/&gt;运营媒介类型为 ：S1/S2/S3/S4时，必填；
    // $dto["media_name"] = "test";
    // ICP备案/许可证号运营媒介类型为 ：S1时必填；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：沪ICP备06046402号-28&lt;/font&gt;
    // $dto["mer_icp"] = "test";
    // *其他有效信息*其他有效信息或链接地址/APP下载地址；类型为S5或S2必填&lt;br/&gt;&lt;font color&#x3D;&quot;green&quot;&gt;示例值：http://download.huifu.com&lt;/font&gt;
    // $dto["other_info"] = "test";
    // *媒介主体与商户主体是否一致*Y/N；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：Y&lt;/font&gt;&lt;br/&gt;运营媒介为S1、S2、S3、S4且企业商户开通快捷或网银，或大额转账，或余额支付或分账业务（20%（不含）-100%），或为个人商户开通分账业务（10%（不含）-100%），必填&lt;br/&gt;若不一致，则需提供ICP备案/APP/微信公众号/小程序主体与商户的使用授权或开发证明材料；
    // $dto["media_mer_common_flag"] = "test";
    // *授权或开发证明材料*运营媒介为S1、S2、S3、S4且媒介主体与商户主体不一致时，且企业商户开通快捷或网银，或大额转账，或余额支付或分账业务（20%（不含）-100%），或为个人商户开通分账业务（10%（不含）-100%），必填&lt;br/&gt;&lt;font color&#x3D;&quot;green&quot;&gt;示例值：57cc7f00-600a-33ab-b614-6221bbf2e530&lt;/font&gt;
    // $dto["authorize_materials"] = "test";
    // 微信APP补充材料运营媒介为S2且开通微信下app支付时选填，具体见[图片上传接口](https://paas.huifu.com/open/doc/api/#/shgl/shjj/api_shjj_shtpsc)
    // $dto["other_material"] = "test";
    // appId运营媒介为S2且开通微信下app支付时必填
    // $dto["app_id"] = "test";
    // appId认证主体名称运营媒介为S2且开通微信下app支付时必填
    // $dto["app_name"] = "test";
    // 补充说明运营媒介为S2且开通微信下app支付时选填
    // $dto["supplement"] = "test";
    // *测试账号*
    // $dto["test_account"] = "";
    // *测试密码*
    // $dto["test_secret"] = "";
    // *运营媒介-首页*
    // $dto["media_front_page"] = "";
    // *运营媒介-服务/商品明细页面*
    // $dto["media_service_page"] = "";
    // *运营媒介-下单场景页面*
    // $dto["media_order_page"] = "";
    // *运营媒介-支付页面*
    // $dto["media_pay_page"] = "";

    $dtoList = array();
    array_push($dtoList, $dto);
    return json_encode($dtoList,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get90fe81beFffa425f9900780abd2b7d6e() {
    $dto = array();
    // *文件id*
    // $dto["file_id"] = "test";
    // *文件类型*
    // $dto["file_type"] = "";

    $dtoList = array();
    array_push($dtoList, $dto);
    return json_encode($dtoList,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function getA69cb1a9D7934d06Ab19E79dfffbf85e() {
    $dto = array();
    // 签约人类型
    // $dto["type"] = "test";
    // 姓名签约人类型&#x3D;其他，必填；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：张三&lt;/font&gt;
    // $dto["name"] = "test";
    // 手机号签约人类型&#x3D;法人/其他 ，必填；注意：**签约人会做姓名+身份证+手机号验证，请正确填写**；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：13917463536&lt;/font&gt;
    // $dto["mobile_no"] = "test";
    // 身份证签约人类型&#x3D;联系人/其他，必填 ；注意：**签约人会做姓名+身份证+手机号验证，请正确填写**；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：320946195712025082&lt;/font&gt;
    // $dto["cert_no"] = "test";
    // 邮箱
    // $dto["email"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get5387a27461e14ca1A379Ee1e7476188b() {
    $dto = array();
    // 文件类型
    // $dto["file_type"] = "test";
    // 文件jfileId
    // $dto["file_id"] = "test";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get8b00023fD3b84f5683bf5d5500dac1fa() {
    $dto = array();
    // 联系人类型
    // $dto["contact_type"] = "test";
    // 联系人姓名联系人类型为经办人时必填；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：张三&lt;/font&gt;
    // $dto["contact_name"] = "test";
    // 联系人证件类型联系人类型为经办人时必填；00：身份证01:护照11：港澳台同胞通行证12：外国人居留证13：港澳居民证14：台湾居民证&lt;br/&gt;&lt;font color&#x3D;&quot;green&quot;&gt;示例值：00&lt;/font&gt;；
    // $dto["cert_type"] = "test";
    // 联系人证件号码联系人类型为经办人时必填；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：32090297512026402&lt;/font&gt;
    // $dto["contact_cert_no"] = "test";
    // 联系人手机号
    // $dto["contact_mobile_no"] = "test";
    // 联系人电子邮箱
    // $dto["contact_email"] = "test";
    // 联系人资料联系人类型为经办人时必填F28-联系人身份证国徽面   F29-联系人身份证人像面F227-微信业务办理授权函&lt;br/&gt;&lt;font color&#x3D;&quot;green&quot;&gt;示例值：&lt;/font&gt;
    // $dto["contact_file_list"] = get5387a27461e14ca1A379Ee1e7476188b();
    // 证件有效期类型
    // $dto["contact_cert_validity_type"] = "test";
    // 证件有效期开始日期
    // $dto["contact_cert_begin_date"] = "test";
    // 证件有效期截止日期
    // $dto["contact_cert_end_date"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get6716711857644126982cEafcfe8c7df9() {
    $dto = array();
    // 文件类型
    // $dto["file_type"] = "test";
    // 文件jfileId
    // $dto["file_id"] = "test";

    $dtoList = array();
    array_push($dtoList, $dto);
    return json_encode($dtoList,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function getB26d91360f7e4cf1Ab2f0e5eb57d4ef4() {
    $dto = array();
    // 登记证书类型
    // $dto["cert_type"] = "test";
    // 证书号
    // $dto["cert_no"] = "test";
    // 证书商户名称
    // $dto["cert_mer_name"] = "test";
    // 注册地址
    // $dto["reg_detail"] = "test";
    // 法人姓名
    // $dto["legal_name"] = "test";
    // 证书有效期类型
    // $dto["cert_validity_type"] = "test";
    // 证书有效期开始日期
    // $dto["cert_begin_date"] = "test";
    // 文件列表
    // $dto["cert_file_list"] = get6716711857644126982cEafcfe8c7df9();
    // 证书有效期截止日期
    // $dto["cert_end_date"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function getA6cf6b95352e48c3AefdC6b307f9fc82() {
    $dto = array();
    // 文件类型
    // $dto["file_type"] = "test";
    // 文件jfileId
    // $dto["file_id"] = "test";

    $dtoList = array();
    array_push($dtoList, $dto);
    return json_encode($dtoList,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get2daf88deE0ee4b93Aaee054b0a90b75c() {
    $dto = array();
    // 证件类型
    // $dto["ubo_cert_type"] = "test";
    // 证件号码
    // $dto["ubo_cert_no"] = "test";
    // 姓名
    // $dto["ubo_name"] = "test";
    // 受益人证件居住地址
    // $dto["ubo_cert_doc_address"] = "test";
    // 证件有效类型
    // $dto["ubo_cert_validity_type"] = "test";
    // 证件有效期开始日期
    // $dto["ubo_cert_begin_date"] = "test";
    // 文件列表
    // $dto["ubo_file_list"] = getA6cf6b95352e48c3AefdC6b307f9fc82();
    // 证件有效期截止日期
    // $dto["ubo_cert_end_date"] = "";

    $dtoList = array();
    array_push($dtoList, $dto);
    return json_encode($dtoList,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function getEef1d2812c4540f998068d839868475e() {
    $dto = array();
    // 经营者/法人是否为受益人
    // $dto["ubo_type"] = "test";
    // 受益人信息列表jsonArray格式,当ubo_type为Y时可不填
    // $dto["ubo_info_list"] = get2daf88deE0ee4b93Aaee054b0a90b75c();

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get6874088c76944eadB5e4Cd83b8342cf1() {
    $dto = array();
    // 文件类型
    // $dto["file_type"] = "test";
    // 文件jfileId
    // $dto["file_id"] = "test";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get38fbcfb0E9ca4d2590ce82d0593e56b2() {
    $dto = array();
    // 文件类型
    // $dto["file_type"] = "test";
    // 文件jfileId
    // $dto["file_id"] = "test";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get3897e4ecB6834ab485798910cc9c1394() {
    $dto = array();
    // 经营场景类型
    // $dto["sales_scenes_type"] = "test";
    // 功能费率仅支持渠道商传入该字段。&lt;font color&#x3D;&quot;green&quot;&gt;示例值：0.06&lt;/font&gt;平台商户为子商户开通微信直连支付时，不支持该字段，取平台商户费率上送微信。
    // $dto["fee_rate"] = "test";
    // 线下场所对应的商家公众号APPID开通线下门店场景时，填入。都填入时，取公众号的上送微信。&lt;font color&#x3D;&quot;green&quot;&gt;示例值：wx51aa91a575359ff5&lt;/font&gt;
    // $dto["biz_sub_jsapi_app_id"] = "test";
    // 线下场所对应的商家小程序APPID开通线下门店场景时，填入。都填入时，取公众号的上送微信。&lt;font color&#x3D;&quot;green&quot;&gt;示例值：wxea9c30a90fs8d3fe&lt;/font&gt;
    // $dto["biz_sub_mini_app_id"] = "test";
    // 服务商公众号 ID开通公众号场景时，直连服务商和商户的公众号 APP ID，二选一填入。&lt;font color&#x3D;&quot;green&quot;&gt;示例值：wx51aa91a575359ff5&lt;/font&gt;
    // $dto["jsapi_app_id"] = "test";
    // 商家公众号APPID开通公众号场景时，直连服务商和商户的公众号 APP ID，二选一填入。&lt;font color&#x3D;&quot;green&quot;&gt;示例值：wxea9c30a90fs8d3fe&lt;/font&gt;
    // $dto["jsapi_sub_app_id"] = "test";
    // 服务商小程序APPID开通小程序场景时，直连服务商和商户的小程序 APP ID，二选一填入。&lt;font color&#x3D;&quot;green&quot;&gt;示例值：wx51aa91a575359ff5&lt;/font&gt;
    // $dto["mini_app_id"] = "test";
    // 商家小程序APPID开通小程序场景时，直连服务商和商户的小程序 APP ID，二选一填入。&lt;font color&#x3D;&quot;green&quot;&gt;示例值：wx51aa91a575359ff5&lt;/font&gt;
    // $dto["mini_sub_app_id"] = "test";
    // 服务商应用APPID开通 APP 场景时，直连服务商和商户的 APP ID，二选一填入。&lt;font color&#x3D;&quot;green&quot;&gt;示例值：wx51aa91a575359ff5&lt;/font&gt;
    // $dto["app_app_id"] = "test";
    // 商家应用APPID开通 APP 场景时，直连服务商和商户的 APP ID，二选一填入。&lt;font color&#x3D;&quot;green&quot;&gt;示例值：wx51aa91a575359ff5&lt;/font&gt;
    // $dto["app_sub_app_id"] = "test";
    // 互联网网站域名开通互联网场景时填入；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：huifu.com&lt;/font&gt;
    // $dto["web_domain"] = "test";
    // 互联网网站对应的商家APPID开通互联网场景时填入；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：wx51aa91a575359ff5&lt;/font&gt;
    // $dto["web_app_id"] = "test";
    // 商家企业微信CorpID开通企业微信场景时填入；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：xxxxx&lt;/font&gt;
    // $dto["sub_corp_id"] = "test";
    // 文件列表
    // $dto["sales_scenes_file_list"] = get38fbcfb0E9ca4d2590ce82d0593e56b2();
    // 文件列表
    // $dto["fee_rate_file_list"] = get6874088c76944eadB5e4Cd83b8342cf1();
    // 门店名称
    // $dto["biz_store_name"] = "";
    // 门店省市编码
    // $dto["biz_address_code"] = "";
    // 门店地址
    // $dto["biz_store_address"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get22c01cdf04b7433eA125D369b9c9a515() {
    $dto = array();
    // 账户类型
    // $dto["card_type"] = "test";
    // 开户名称
    // $dto["card_name"] = "test";
    // 开户银行
    // $dto["bank_code"] = "test";
    // 开户银行省编码
    // $dto["prov_id"] = "test";
    // 开户银行市编码
    // $dto["area_id"] = "test";
    // 开户银行联行号开户银行联行号与开户银行全称（含支行)二选一；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：102290026507&lt;/font&gt;
    // $dto["branch_code"] = "test";
    // 开户银行全称（含支行)开户银行联行号与开户银行全称（含支行)二选一；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：中国工商银行股份有限公司上海市中山北路支行&lt;/font&gt;
    // $dto["branch_name"] = "test";
    // 银行账号
    // $dto["card_no"] = "test";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get7eb6ea5299b846ee83950d68c6adadba() {
    $dto = array();
    // 文件类型
    // $dto["file_type"] = "test";
    // 文件jfileId
    // $dto["file_id"] = "test";

    $dtoList = array();
    array_push($dtoList, $dto);
    return json_encode($dtoList,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get3d496791F6aa4c90A1bc80e6f7bbbb71() {
    $dto = array();
    // 申请服务
    // $dto["service_code"] = "test";
    // 功能服务appid
    // $dto["sub_app_id"] = "test";
    // 功能开关
    // $dto["switch_state"] = "test";
    // 功能费率(%)
    // $dto["fee_rate"] = "test";
    // 操作类型ADD-新增， UPDATE-修改， 默认新增；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：ADD&lt;/font&gt;
    // $dto["operate_type"] = "test";
    // 联系人信息jsonObject字符串,新增时必填
    // $dto["contact_info"] = get8b00023fD3b84f5683bf5d5500dac1fa();
    // 特殊主体登记证书jsonObject字符串，商户营业执照类型为政府机关/事业单位/其他组织时，传入相应信息。新增时需填入
    // $dto["certificate_info"] = getB26d91360f7e4cf1Ab2f0e5eb57d4ef4();
    // 最终受益人信息jsonObject字符串，商户类型为企业时，微信侧必填。（如果基本信息里有的话，可以不传取 huifu_id 对应的信息）。新增时填入
    // $dto["ubo_info"] = getEef1d2812c4540f998068d839868475e();
    // 经营场景jsonObject字符串，新增时填入
    // $dto["sales_info"] = get3897e4ecB6834ab485798910cc9c1394();
    // 银行账户信息jsonObject字符串，该字段不填时，取商户在汇付系统录入的结算账号信息。新增或修改时填入，修改时必填
    // $dto["wx_card_info"] = get22c01cdf04b7433eA125D369b9c9a515();
    // 补充说明信息
    // $dto["business_addition_msg"] = "";
    // 补充说明文件列表
    // $dto["addition_file_list"] = get7eb6ea5299b846ee83950d68c6adadba();

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get1e1c95b3Ea45423c887dFa88ab799293() {
    $dto = array();
    // 微信子商户号
    // $dto["sub_mch_id"] = "test";
    // 配置集合
    // $dto["wx_zl_pay_conf_list"] = get3d496791F6aa4c90A1bc80e6f7bbbb71();

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function getC1de940213f64aeaB4cdE5fcbeef1c5e() {
    $dto = array();
    // 文件类型
    // $dto["file_type"] = "test";
    // 文件jfileId
    // $dto["file_id"] = "test";

    $dtoList = array();
    array_push($dtoList, $dto);
    return json_encode($dtoList,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get9522595eA80e4028Af24976f865d4f4a() {
    $dto = array();
    // 申请类型
    // $dto["apply_type"] = "test";
    // 商户支付宝账号
    // $dto["account"] = "test";
    // 服务费率仅支持渠道商。平台商户调用不支持该字段服务费率（%），0.38~3之间，精确到0.01。&lt;font color&#x3D;&quot;green&quot;&gt;示例值：0.06&lt;/font&gt;
    // $dto["fee_rate"] = "test";
    // 文件列表
    // $dto["file_list"] = getC1de940213f64aeaB4cdE5fcbeef1c5e();
    // 联系人姓名
    // $dto["contact_name"] = "";
    // 联系人手机号
    // $dto["contact_mobile_no"] = "";
    // 联系人电子邮箱
    // $dto["contact_email"] = "";
    // 订单授权凭证
    // $dto["order_ticket"] = "";
    // 营业执照编号
    // $dto["license_code"] = "";
    // 营业执照有效期类型
    // $dto["license_validity_type"] = "";
    // 营业执照有效期开始日期
    // $dto["license_begin_date"] = "";
    // 营业执照有效期截止日期
    // $dto["license_end_date"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function getF49bb1a725b14b029882574af6c44da7() {
    $dto = array();
    // 分账比例
    // $dto["fee_rate"] = "test";
    // 汇付Id
    // $dto["huifu_id"] = "test";

    $dtoList = array();
    array_push($dtoList, $dto);
    return $dtoList;
}

function getF791181e0a3b4aed8660677aa7c4a8e3() {
    $dto = array();
    // *业务模式说明*
    // $dto["busi_instruction"] = "test";
    // *资金流向说明*
    // $dto["capital_instruction"] = "test";
    // *功能开通用途说明*
    // $dto["function_instruction"] = "test";

    return $dto;
}

function get88a5c6cf765647ebB990D9c38cad84f4() {
    $dto = array();
    // 分账规则来源
    // $dto["rule_origin"] = "test";
    // 分账开关
    // $dto["div_flag"] = "test";
    // 最大分账比例%
    // $dto["apply_ratio"] = "test";
    // 分账模式
    // $dto["scene"] = "test";
    // 分账明细
    // $dto["acct_split_bunch_list"] = getF49bb1a725b14b029882574af6c44da7();
    // 生效类型
    // $dto["start_type"] = "";
    // 交易手续费外扣开关
    // $dto["out_fee_flag"] = "";
    // 交易手续费外扣时的账户类型
    // $dto["out_fee_acct_type"] = "";
    // 交易手续费外扣汇付ID
    // $dto["out_fee_huifuid"] = "";
    // 手续费%
    // $dto["split_fee_rate"] = "";
    // 固定手续费
    // $dto["per_amt"] = "";
    // 业务情况说明
    // $dto["split_ext_info"] = getF791181e0a3b4aed8660677aa7c4a8e3();

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get2ec9b470Dc304f2d87e23f7361dec0e3() {
    $dto = array();
    // 借记手续费（%）借记卡费率与贷记卡费率不能同时为空;保留2位小数，最大值100.00，最小值0.00；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：0.02&lt;/font&gt;
    // $dto["debit_fee_rate"] = "test";
    // 贷记手续费（%）借记卡费率与贷记卡费率不能同时为空;保留2位小数，最大值100.00，最小值0.00；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：0.06&lt;/font&gt;
    // $dto["credit_fee_rate"] = "test";
    // 状态开关
    // $dto["switch_state"] = "";
    // 是否交易手续费外扣
    // $dto["out_fee_flag"] = "";
    // 交易手续费外扣汇付ID
    // $dto["out_fee_huifuid"] = "";
    // 交易手续费外扣时的账户类型
    // $dto["out_fee_acct_type"] = "";
    // 云闪付免密支付开通标识
    // $dto["cloud_quick_pass_secret_free_flag"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get1b63be86018f48df9c0587c62ea0ce51() {
    $dto = array();
    // 代发业务类型
    // $dto["surrogate_type"] = "test";
    // 手续费（固定/元）手续费（固定/元），保留小数点后两位；fee_formula_type为05，06时必填 &lt;font color&#x3D;&quot;green&quot;&gt;示例值：1.00&lt;/font&gt;
    // $dto["fix_amt"] = "test";
    // 手续费（百分比/%）手续费（百分比/%），保留小数点后两位；取值范围[0.00,100.00]；fee_formula_type为01，02，03，06时必填 &lt;font color&#x3D;&quot;green&quot;&gt;示例值：0.05&lt;/font&gt;
    // $dto["fee_rate"] = "test";
    // 代发手续费计费模式01: 百分比手续费，无封顶值或保底值&lt;br/&gt;02: 百分比手续费，有保底值&lt;br/&gt;03: 百分比手续费，有封顶值&lt;br/&gt;05: 固定手续费 &lt;br/&gt;06: 固定手续费+百分比手续费&lt;br/&gt;为空默认06 &lt;font color&#x3D;&quot;green&quot;&gt;示例值：06&lt;/font&gt;
    // $dto["fee_formula_type"] = "test";
    // 手续费封顶值（固定/元）手续费封顶值（固定/元），保留小数点后两位；fee_formula_type为03时必填 &lt;font color&#x3D;&quot;green&quot;&gt;示例值：100.00&lt;/font&gt;
    // $dto["fee_max_amt"] = "test";
    // 手续费保底值（固定/元）手续费保底值（固定/元），保留小数点后两位；fee_formula_type为02时必填 &lt;font color&#x3D;&quot;green&quot;&gt;示例值：1.00&lt;/font&gt;
    // $dto["fee_min_amt"] = "test";
    // 开通状态
    // $dto["switch_state"] = "";
    // 是否交手续费外扣标记
    // $dto["out_fee_flag"] = "";
    // 交易手续费外扣时账户类型
    // $dto["out_fee_acct_type"] = "";
    // 交易手续费外扣汇付ID
    // $dto["out_fee_huifu_id"] = "";
    // 是否允许对私代发
    // $dto["surrogate_private_flag"] = "";

    $dtoList = array();
    array_push($dtoList, $dto);
    return json_encode($dtoList,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function getB124d77d63864441989948ade3348d8d() {
    $dto = array();
    // 大额支付业务模式
    // $dto["business_model"] = "test";
    // 费率（%）开通大额业务时必须填写一种收费方式；大于0,保留2位小数；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：1.00&lt;/font&gt;
    // $dto["fee_rate"] = "test";
    // 交易手续费（固定/元）开通大额业务时必须填写一种收费方式；大于0,保留2位小数；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：10.00&lt;/font&gt;
    // $dto["fee_fix_amt"] = "test";
    // 功能开关
    // $dto["switch_state"] = "";
    // 大额调账标识申请类型
    // $dto["biz_type"] = "";
    // 是否允许绑卡支付
    // $dto["mer_same_card_recharge_flag"] = "";
    // 是否允许用户入账
    // $dto["allow_user_deposit_flag"] = "";
    // 备付金固定账号模式自动退款
    // $dto["provisions_auto_refund_flag"] = "";

    $dtoList = array();
    array_push($dtoList, $dto);
    return json_encode($dtoList,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get9e01d033910d42e992d65f2a84f032db() {
    $dto = array();
    // 大额支付配置列表
    // $dto["large_amt_pay_config_info_list"] = getB124d77d63864441989948ade3348d8d();
    // 交易手续费外扣huifuId交易手续费外扣时必填；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：6666000108854952&lt;/font&gt;
    // $dto["out_fee_huifu_id"] = "test";
    // 交易手续费外扣账户号交易手续费外扣时必填；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：F00598602&lt;/font&gt;
    // $dto["out_fee_acct_id"] = "test";
    // 交易手续费外扣标记
    // $dto["out_fee_flag"] = "";
    // 商户付款方卡类型
    // $dto["mer_payer_card_type"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get56845c6d0314448bA33a98ac93f6bbbd() {
    $dto = array();
    // 代发复核开关
    // $dto["agent_recheck_flag"] = "";
    // 复核授权商户号
    // $dto["agent_recheck_huifu_id"] = "";
    // 复核类型
    // $dto["agent_recheck_type"] = "";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get26a5516f2a1c474a8b0287b61628f8b6() {
    $dto = array();
    // 操作人姓名银行名称非平安银行时，需填写；示例：张三
    // $dto["user_name"] = "test";
    // 操作人手机号银行名称非平安银行时，需填写；示例：13333333333
    // $dto["operator_phone"] = "test";
    // 付款方账号
    // $dto["acct_no"] = "test";
    // 付款方账户名称
    // $dto["acct_name"] = "test";
    // 开户行联行号
    // $dto["bank_branch_code"] = "test";
    // 开户行行名
    // $dto["bank_branch_name"] = "test";
    // 签约申请生效日期银行名称非平安银行时，需填写；示例：20251219
    // $dto["sign_start_date"] = "test";
    // 签约申请失效日期银行名称非平安银行时，需填写；示例：20261219
    // $dto["sign_end_date"] = "test";
    // 机构编码
    // $dto["org_code"] = "test";
    // 付款方账户类型
    // $dto["acct_type"] = "";
    // 附言
    // $dto["remark"] = "";

    return $dto;
}

function get7a07b1b00c2d46b48cf5A9667f9934c7() {
    $dto = array();
    // 捷行付手续费外扣汇付ID捷行付设置手续费时必填；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：6666000108854952&lt;/font&gt;
    // $dto["out_fee_huifuid"] = "test";
    // 捷行付手续费扣款账户类型捷行付手续费外扣时必填；01-基本户(默认)，05-充值户；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：01&lt;/font&gt;
    // $dto["out_fee_acct_type"] = "test";
    // 虚拟卡开卡手续费（元）
    // $dto["open_card_fix_fee"] = "";
    // 虚拟卡额度发放手续费（%）
    // $dto["quota_issue_fee_rate"] = "";
    // 捷行付手续费内外扣标记
    // $dto["out_fee_flag"] = "";

    return $dto;
}

function get340919caE1604c7f836dC877e59de295() {
    $dto = array();
    // 账户类型
    // $dto["acct_type"] = "test";
    // 银行名称
    // $dto["bank_name"] = "test";
    // 银行账户信息当账户类型为银行账户时必填
    // $dto["jxf_bank_info"] = get26a5516f2a1c474a8b0287b61628f8b6();
    // 付款确认请求URL付款确认标识为Y时，该字段必填
    // $dto["pay_confirm_req_url"] = "test";
    // 手续费信息
    // $dto["jxf_fee_info"] = get7a07b1b00c2d46b48cf5A9667f9934c7();
    // 付款确认标识
    // $dto["pay_confirm_flag"] = "";

    return $dto;
}

function getFb7132ac2f87465b866573260a345404() {
    $dto = array();
    // 捷行付手续费外扣汇付ID捷行付设置手续费时必填；&lt;font color&#x3D;&quot;green&quot;&gt;示例值：6666000108854952&lt;/font&gt;
    // $dto["out_fee_huifuid"] = "test";
    // 虚拟卡开卡手续费（元）
    // $dto["open_card_fix_fee"] = "";
    // 虚拟卡额度发放手续费（%）
    // $dto["quota_issue_fee_rate"] = "";
    // 捷行付手续费内外扣标记
    // $dto["out_fee_flag"] = "";
    // 捷行付手续费扣款账户类型
    // $dto["out_fee_acct_type"] = "";

    return $dto;
}

function getD401176f53ad41719a5c44100714e724() {
    $dto = array();
    // 付款背景介绍
    // $dto["payment_background"] = "";
    // 适用场景，多选逗号分隔
    // $dto["apply_scenes"] = "";
    // 微信商户号
    // $dto["sub_mch_id"] = "";
    // 微信企业码手续费信息
    // $dto["jxf_fee_info"] = getFb7132ac2f87465b866573260a345404();

    return $dto;
}

function get2d34db1c19004577B08cD2f6ce30cf84() {
    $dto = array();
    // 银行模式配置当开通bank_pay_open_flag时必填
    // $dto["jxf_bank_pay_info"] = get340919caE1604c7f836dC877e59de295();
    // 默认通道当开通bank_pay_open_flag或wx_ent_pay_open_flag时必填。1-银行通道 2-微信企业码
    // $dto["default_channel"] = "test";
    // 银行模式开关
    // $dto["bank_pay_open_flag"] = "";
    // 微信企业码模式开关
    // $dto["wx_ent_pay_open_flag"] = "";
    // 微信企业码模式配置
    // $dto["wx_ent_pay_info"] = getD401176f53ad41719a5c44100714e724();

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get9355e8331bec43ff94be595c662433a3() {
    $dto = array();
    // 合单支付模式
    // $dto["merge_pay_mode"] = "test";

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function getAcb53ea3D02b4136Ab428e46c66fcd30() {
    $dto = array();
    // 合单支付开关
    // $dto["merge_pay_flag"] = "test";
    // 合单支付配置合单支付配置 （当合单支付开关为开时必填）
    // $dto["merge_pay_config"] = get9355e8331bec43ff94be595c662433a3();

    return json_encode($dto,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}

function get7913e0cc213b4874A73e9d4a31f44ea0() {
    $dto = array();
    // 手续费（%）
    // $dto["fee_rate"] = "";
    // 最低收取手续费（元）
    // $dto["fee_min_amt"] = "";
    // 是否交易手续费外扣
    // $dto["out_fee_flag"] = "";
    // 交易手续费外扣汇付ID
    // $dto["out_fee_huifuid"] = "";
    // 交易手续费外扣时的账户类型
    // $dto["out_fee_acct_type"] = "";

    $dtoList = array();
    array_push($dtoList, $dto);
    return json_encode($dtoList,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}



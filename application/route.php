<?php

// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006~2016 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------

use think\Route;
Route::domain('www',
    [
        '/' =>  ['index/index/index', ['method' => 'get']],//首页
        'test' =>  ['index/test/index', ['method' => 'get']],//首页
        'dmzs$' =>  ['index/index/dmzs', ['method' => 'get']],//店面展示
        'dmzs-<id>$' =>  ['index/index/dmzs_show', ['method' => 'get']],//店面展示
        'zsjm$' =>  ['index/index/zsjm', ['method' => 'get']],//首页

        'product/[:type_id]$' =>  ['index/product/index', ['method' => 'get']],//产品展示
        'product-<id>$' =>  ['index/product/product_show', ['method' => 'get']],//产品详情

        'gy-<type>$'                => ['index/gy/show', ['method' => 'get']],//

        'news/[:type]$'                => ['index/news/news_list', ['method' => 'get|post']],//
        'news-<id>$'                => ['index/news/show', ['method' => 'get']],//
        'news_show-<id>$'                => ['index/news/show1', ['method' => 'get']],//

        //api
        'liuyan/add$' =>  ['api/liuyan/add', ['method' => 'post']],//留言
        //api end

        //插件
        //图片裁剪
        'addons/cropper/[:controller]/[:action]' =>  [
            "\\think\\addons\\Route@execute?addon=cropper",
            [
                'method' => 'GET'
            ]
        ],
        'addons/ueditor/[:controller]/[:action]' =>  [
            "\\think\\addons\\Route@execute?addon=ueditor",
            [
                'method' => 'GET'
            ]
        ],
        'index/ajax/lang$' =>  ['index/ajax/lang', ['method' => 'get']],//
        //插件end

        'captcha/[:id]' =>  [
            "\\think\\captcha\\CaptchaController@index",
            [
                'method' => 'GET'
            ]
        ],//验证码
    ]);

Route::domain('m',
    [
        //'/' =>  ['m/index/index', ['method' => 'get']],//首页
        '/' =>  ['m/index/zsjm', ['method' => 'get']],//首页
        'test$' =>  ['m/index/test', ['method' => 'get']],//
        'zsjm$' =>  ['m/index/zsjm1', ['method' => 'get']],//招商加盟
        'dmzs$' =>  ['m/index/dmzs', ['method' => 'get']],//店面展示
        'dmzs-<id>$' =>  ['m/index/dmzs_show', ['method' => 'get']],//店面展示

        'product/[:type_id]$' =>  ['m/product/index', ['method' => 'get']],//产品展示
        'product-<id>$' =>  ['m/product/product_show', ['method' => 'get']],//产品详情

        'gy-<type>$'                => ['m/gy/show', ['method' => 'get']],//

        'news/[:type]$'                => ['m/news/news_list', ['method' => 'get|post']],//
        'news-<id>$'                => ['m/news/show', ['method' => 'get']],//
        'news_show-<id>$'                => ['m/news/show1', ['method' => 'get']],//
        //api
        'liuyan/add$' =>  ['api/liuyan/add', ['method' => 'post']],//留言
        //api end
    ]);

//商家
Route::domain('store',
    [
        '/' =>  ['store/index/index', ['method' => 'get|post']],//首页
        'user_list$' =>  ['store/index/user_list', ['method' => 'get|post']],//首页-用户列表
        'get_user_list$' =>  ['store/index/get_user_list', ['method' => 'get|post']],//首页-用户列表1
        'safe$' =>  ['store/index/safe', ['method' => 'get|post']],//安全中心
        'safe1$' =>  ['store/index/safe1', ['method' => 'get|post']],//安全中心-修改密码
        'hd/index$' =>  ['store/hd/index', ['method' => 'get']],//活动设置
        'hd/set_hd1$' =>  ['store/hd/set_hd1', ['method' => 'post']],//满减活动设置
        'hd/set_hd2$' =>  ['store/hd/set_hd2', ['method' => 'post']],//优惠券设置
        'hd/set_hd3$' =>  ['store/hd/set_hd3', ['method' => 'post']],//礼品活动设置

        'upload_img$' =>  ['store/index/upload', ['method' => 'post']],//上传图片
        'upload_img1$' =>  ['store/index/upload1', ['method' => 'post']],//上传图片

        'money_list$' =>  ['store/money/money_list', ['method' => 'get|post']],//资金明细
        'money_list1$' =>  ['store/money/test', ['method' => 'get|post']],//资金明细
        'money/get_list$' =>  ['store/money/get_list', ['method' => 'get|post']],//资金明细-分页
        'money/get_list1$' =>  ['store/money/get_list1', ['method' => 'get|post']],//资金明细

        'bank/index$' =>  ['store/bank/index', ['method' => 'get']],//银行卡
        'bank/set_bank$' =>  ['store/bank/set_bank', ['method' => 'post']],//设置银行卡信息
        'bank/withdrawal$' =>  ['store/bank/withdrawal', ['method' => 'get|post']],//提现
        'bank/get_withdrawal_list$' =>  ['store/bank/get_withdrawal_list', ['method' => 'get|post']],//提现记录

        'money/tj$' =>  ['store/money/tj', ['method' => 'get|post']],//资金统计
        'money/tj_list$' =>  ['store/money/tj_list', ['method' => 'get|post']],//资金统计-分页.

        'money/consumption$' =>  ['store/money/consumption', ['method' => 'get|post']],//消费档次

        'get_sms_code$' =>  ['store/sms/send', ['method' => 'get|post']],//获取验证码

        'rem_index$' =>  ['store/rem/rem_index', ['method' => 'get|post']],//推广设置
//        'rem_list$' =>  ['store/rem/rem_list', ['method' => 'get']],//授权推广列表
//        'rem/get_list$' =>  ['store/rem/get_list', ['method' => 'get|post']],//授权推广
//        'rem/add$' =>  ['store/rem/add', ['method' => 'get|post']],//添加授权推广
//        'rem/edit$' =>  ['store/rem/edit', ['method' => 'get|post']],//修改授权推广

        'user/index$' =>  ['store/user/index', ['method' => 'get|post']],//商家-z中心
        'user/get_user_info$' =>  ['store/user/get_user_info', ['method' => 'get|post']],//获取用户信息
        'user/pay$' =>  ['store/user/pay', ['method' => 'get|post']],//支付
        'login$' =>  ['store/user/login', ['method' => 'get|post']],//商家登录
        'logout$' =>  ['store/user/logout', ['method' => 'get|post']],//退出

        'user/get_code$' =>  ['store/user/get_code', ['method' => 'get']],//验证码 地址别改,前端有用
        'user/check_code$' =>  ['store/user/check_code', ['method' => 'post']],//校验验证码 地址别改,前端有用

        'goods/goods_list$' =>  ['store/goods/goods_list', ['method' => 'get|post']],//租赁商品列表
        'goods/get_list$' =>  ['store/goods/get_list', ['method' => 'get|post']],//租赁商品列表
        'goods/add$' =>  ['store/goods/add', ['method' => 'get|post']],//租赁商品-添加
        'goods/edit$' =>  ['store/goods/edit', ['method' => 'get|post']],//租赁商品-编辑
        'goods/xiajia$' =>  ['store/goods/xiajia', ['method' => 'post']],//租赁商品-下架

        'order/order_list$' =>  ['store/order/order_list', ['method' => 'get|post']],//租赁订单列表
        'order/get_list$' =>  ['store/order/get_list', ['method' => 'get|post']],//租赁订单列表

        'order/edit$' =>  ['store/order/edit', ['method' => 'get|post']],//操作租赁订单
        'order/operation$' =>  ['store/order/operation', ['method' => 'get|post']],//提交-操作租赁订单
        //退款中订单查询
        'timing/query_refund$' =>  ['store/timing/query_refund', ['method' => 'get']],//退款中订单定时查询

        'sms/group$' =>  ['store/sms/group', ['method' => 'get|post']],//群发短信
        'sms/sendSmsBatch$' =>  ['store/sms/sendSmsBatch', ['method' => 'get|post']],//群发短信
        'sms/record$' =>  ['store/sms/record', ['method' => 'get|post']],//群发短信
        'sms/get_record$' =>  ['store/sms/get_record', ['method' => 'get|post']],//群发短信

        'goods/material$' =>  ['store/goods/material', ['method' => 'get|post']],
        'goods/material_list$' =>  ['store/goods/material_list', ['method' => 'get|post']],
        'goods/select_material$' =>  ['store/goods/select_material', ['method' => 'get|post']],
    ]);

Route::domain('api',
    [
        '/' =>  ['api/index/index', ['method' => 'get|post']],//
        'lately_store' =>  ['api/index/lately_store', ['method' => 'get|post']],//最近门店
        'index1' =>  ['api/index/index1', ['method' => 'post']],//门店列表 城市版本


        'liuyan/add$' =>  ['api/liuyan/add', ['method' => 'post']],//留言

        //商品
        'goods/index' =>  ['api/goods/getGoodsIndex', ['method' => 'post']],//获取所有在售商品
        'goods/get_goods_list' =>  ['api/goods/getGoodsList', ['method' => 'post']],//获取所有在售商品列表
        'goods/get_info' =>  ['api/goods/getInfo', ['method' => 'get|post']],//获取商品信息
        'goods/add_gwc' =>  ['api/goods/add_gwc', ['method' => 'get|post']],//加入购物车
        'goods/get_gwc_info' =>  ['api/goods/get_gwc_info', ['method' => 'get|post']],//购物车-商品信息
        'goods/get_submit_info' =>  ['api/goods/get_submit_info', ['method' => 'get|post']],//获取提交订单信息
        'goods/get_order_list' =>  ['api/goods/getOrderList', ['method' => 'post']],//获取订单列表
        'goods/order_info' =>  ['api/goods/order_info', ['method' => 'post']],//获取已提交的订单信息
        'goods/cancel_order' =>  ['api/goods/cancel_order', ['method' => 'post']],//取消订单
        'goods/balance_pay' =>  ['api/goods/balance_pay', ['method' => 'post']],//余额支付
        //商品end

        'get_hd2_list$' =>  ['api/hd/get_hd2_list', ['method' => 'post']],//优惠券列表

        'news_index$' =>  ['api/news/index', ['method' => 'post']],//新闻中心
        'news_show$' =>  ['api/news/show', ['method' => 'post']],//新闻详情
        'get_v_list$' =>  ['api/news/get_v_list', ['method' => 'post']],//视频列表
        'get_video$' =>  ['api/news/get_video', ['method' => 'post']],//视频点击

        'md_info$' =>  ['api/index/md_info', ['method' => 'post']],//门店详情
        'lq_hd2$' =>  ['api/index/get_hd2', ['method' => 'post']],//领取优惠券
        'lq_hd3$' =>  ['api/index/get_hd3', ['method' => 'post']],//领取礼品
        //验证码
        'get_code$' =>  ['api/tncode/get_code', ['method' => 'get']],//获取验证码
        'check_code$' =>  ['api/tncode/check_code', ['method' => 'get|post']],//验证验证码
        //验证码 end
        //推广
        'rem_info$' =>  ['api/rem/rem_info', ['method' => 'post']],//获取推广信息
        'rem_list$' =>  ['api/rem/rem_list', ['method' => 'post']],//获取推广信息
        'get_guize$' =>  ['api/rem/get_guize', ['method' => 'post']],//获取规则
        //推广 end

        //支付
        'wx_pay$' =>  ['api/pay/wx_pay', ['method' => 'post']],//微信支付发起
        'wx_notifyx$' =>  ['api/pay/wx_notifyx', ['method' => 'get|post']],//微信支付回调

        //推广 end

        //银行卡
        'add_bank$' =>  ['api/bank/add_bank', ['method' => 'post']],//添加收款信息
        'bank_type$' =>  ['api/bank/bank_type', ['method' => 'post']],//银行卡信息
        'get_bank$' =>  ['api/bank/get_bank', ['method' => 'post']],//收款信息
        'bank_info$' =>  ['api/bank/bank_info', ['method' => 'post']],//收款信息-详情
        'edit_bank$' =>  ['api/bank/edit_bank', ['method' => 'post']],//编辑收款信息
        //银行卡end


        'upload_img$' =>  ['api/index/upload', ['method' => 'post']],//上传图片
        'get_sms_code$' =>  ['api/sms/send', ['method' => 'get|post']],//获取验证码

        'up_avatar$' =>  ['api/user/up_avatar', ['method' => 'post']],//上传头像
        'user_info$' =>  ['api/user/index', ['method' => 'post']],//用户信息

        'login$' =>  ['api/user/login', ['method' => 'post']],//登录
        'wx_login$' =>  ['api/user/wx_login', ['method' => 'post']],//微信-登录，注册
        'logout$' =>  ['api/user/logout', ['method' => 'post']],//退出登录
        'register$' =>  ['api/user/register', ['method' => 'get|post']],//注册
        'resetpwd$' =>  ['api/user/resetpwd', ['method' => 'post']],//忘记密码
        'up_profile$' =>  ['api/user/profile', ['method' => 'post']],//修改个人信息
        'changepwd$' =>  ['api/user/changepwd', ['method' => 'post']],//修改密码
        'bd_md$' =>  ['api/user/bd_md', ['method' => 'post']],//门店绑定
        'safety$' =>  ['api/user/safety', ['method' => 'post']],//安全中心

        'pay/code$' =>  ['api/money/get_code', ['method' => 'post']],//提交充值
        'recharge_add$' =>  ['api/money/recharge', ['method' => 'post']],//提交充值
        'get_recharge$' =>  ['api/money/get_recharge', ['method' => 'post']],//获取充值信息
        'get_recharge1$' =>  ['api/money/get_recharge1', ['method' => 'post']],//获取充值信息 新版本 20201118 上线后上面可去除
        'recharge_log$' =>  ['api/money/recharge_log', ['method' => 'post']],//充值记录
        'get_fk$' =>  ['api/money/get_fk', ['method' => 'post']],//付款信息

        'get_withdrawal$' =>  ['api/money/get_withdrawal', ['method' => 'post']],//获取提现基本信息
        'withdrawal_add$' =>  ['api/money/withdrawal', ['method' => 'post']],//提交提现
        'withdrawal_log$' =>  ['api/money/withdrawal_log', ['method' => 'post']],//提现记录
        //资金
        'money_log$' =>  ['api/money/money_log', ['method' => 'post']],//资金记录
        'money_info$' =>  ['api/money/money_info', ['method' => 'post']],//资金明细
        //资金 end

        //租赁
        'lease/get_lease_goods_list$' =>  ['api/Lease/getLeaseGoodsList', ['method' => 'post']],//租赁商品猎捕
        'lease/get_info$' =>  ['api/Lease/getInfo', ['method' => 'post']],//租赁商品详情
        'lease/order$' =>  ['api/Lease/order', ['method' => 'post']],//订单详情
        'lease/get_list$' =>  ['api/Lease/get_list', ['method' => 'post']],//订单列表
        'lease/order_info$' =>  ['api/Lease/order_info', ['method' => 'post']],//订单信息
        'lease/cancel_order$' =>  ['api/Lease/cancel_order', ['method' => 'post']],//取消订单
        'lease/balance_pay$' =>  ['api/Lease/balance_pay', ['method' => 'post']],//租赁-余额支付
        //租赁 end
        //地址
        'get_city$' =>  ['api/address/getCity', ['method' => 'post']],//获取城市列表
        'address/add$' =>  ['api/address/add', ['method' => 'post']],//添加地址
        'address/get_list$' =>  ['api/address/get_list', ['method' => 'post']],//地址列表
        'address/switch_default$' =>  ['api/address/switch_default', ['method' => 'post']],//变更默认地址
        //地址end
        'news_ad$' =>  ['api/news/news_ad', ['method' => 'post']],//广告
    ]);
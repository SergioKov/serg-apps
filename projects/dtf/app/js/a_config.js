
//==================================================================//
//start - header
//==================================================================//
const header = document.querySelector('header');
const hamburger = document.getElementById('hamburger');
const head_block_almacen_uso = document.getElementById('head_block_almacen_uso');

const menu_contenido = document.getElementById('menu_contenido');
const eid_puntosMenu = document.getElementById('puntosMenu');
const los_puntosMenu_ul = eid_puntosMenu.querySelector('ul');

//==================================================================//
//end - header
//==================================================================//


//==================================================================//
//start - main
//==================================================================//
const eid_main = document.getElementById('main');














//==================================================================//
//end - main
//==================================================================//












//==================================================================//
//start - modal.js
//==================================================================//
const eid_myModal = document.getElementById('myModal');
const eid_myModalContent = document.getElementById('myModalContent');

const eid_modcont_header = document.getElementById('modcont_header');
const eid_modcont_body = document.getElementById('modcont_body');
const eid_modcont_footer = document.getElementById('modcont_footer');

const eid_bl_modalTop = document.getElementById('bl_modalTop');
const eid_bl_modalCenter = document.getElementById('bl_modalCenter');
const eid_bl_modalBottom = document.getElementById('bl_modalBottom');
const eid_bl_modalFull = document.getElementById('bl_modalFull');

const eid_bl_modalTopInner = document.getElementById('bl_modalTopInner');
const eid_bl_modalCenterInner = document.getElementById('bl_modalCenterInner');
const eid_bl_modalBottomInner = document.getElementById('bl_modalBottomInner');
const eid_bl_modalFullInner = document.getElementById('bl_modalFullInner');

const eid_h4_text = document.getElementById('h4_text');//text en el header de modcont_header
//==================================================================//
//end - modal.js
//==================================================================//


//==================================================================//
//start - toast
//==================================================================//
const eid_toast_container = document.getElementById("toast_container");
//==================================================================//
//end - toast
//==================================================================//






//====================================================//
//Medidas de pantallas para Media Queries - START
//====================================================//

//MOBILE (0px - 767px)
//const pantallaMobileMinPx = 0;//por ahora no lo uso...
//const pantallaMobileMaxPx = 575;//por ahora no lo uso...
const pantallaMobileMaxPx = 767;//por ahora no lo uso...

//TABLET (768px - )
let pantallaTabletMinPx = 768;//valor de tablet y mas (se usa muchisimo!)
//let pantallaTabletMaxPx = 991;//no uso


//let pantallaDesktopSmallMinPx = 992;//no uso
let pantallaTabletMaxPx = 1023;//uso 1 vez!

let pantallaDesktopSmallMinPx = 1024;//uso 1 vez
//let pantallaDesktopSmallMaxPx = 1199;// no uso

//let pantallaDesktopBigMinPx = 1200;//no uso

//Para ver en tablet verticalmente como en móvil
let modoMobile = false;//[true,false]//para ver como si fuera el móvil en tablet 

if(modoMobile){
    pantallaTabletMinPx = 1201;//pongo 1201 y no 1200 ya qye Samsung tab A9+ verticalmente es de 1200
    pantallaTabletMaxPx = 1439;//uso 1 vez
    pantallaDesktopSmallMinPx = 1439;//uso 1 vez
}
//====================================================//
//Medidas de pantallas para Media Queries - END
//====================================================//











let permitirShowToast = true;//para evitar mostrar varios toasts seguidos. uso con song_ajustes


let obj_ajustes_def = {
    objFindParamsAlmacen: {
        words_input: "alco",
        modo: 3,
        buscar_en: 1,
        findedRows: 0,
    },
    objFindParamsCliente: {
        words_input: "demko",
        modo: 3,
        buscar_en: 1,
        findedRows: 0,
    },
    objFindParamsClienteSm: {
        words_input: "demko",
        modo: 3,
        buscar_en: 1,
        findedRows: 0,
    },
    objFindParamsProducto: {
        words_input: "dtf",
        modo: 3,
        buscar_en: 1,
        findedRows: 0,
    },
    objFindParamsServicio: {
        words_input: "10",
        modo: 3,
        buscar_en: 1,
        findedRows: 0,
    },    
    objFindParamsBono: {
        words_input: "5",
        modo: 3,
        buscar_en: 1,
        findedRows: 0,
    },
    objFindParamsTarifa: {
        words_input: "10",
        modo: 3,
        buscar_en: 1,
        findedRows: 0,
    },
    objFindParamsTaquilla: {
        words_input: "1",
        modo: 3,
        buscar_en: 1,
        findedRows: 0,
    },
    objFindParamsPedido: {
        words_input: "10",
        modo: 3,
        buscar_en: 1,
        findedRows: 0,
    },    
    objFindParamsPedidoSm: {
        words_input: "10",
        modo: 3,
        buscar_en: 1,
        findedRows: 0,
    },    
    objFilterParamsPedido: {//filtrar pedido
        // Búsqueda por palabras
        words_input: '',
        modo: 3,
        buscar_en: 1,
        findedRows: 0,

        // Filtros múltiples
        arr_id_almacen: [],
        arr_id_cliente: [],
        arr_canal_venta: [],
        arr_iva_incluido: [],
        arr_id_taquilla: [],
        arr_estado_pedido: [],
        arr_tipo_pago: [],
        arr_estado_pago: [],
        arr_canal_aviso: [],

        // Filtros de fecha
        fecha_desde: '',
        fecha_hasta: '',

        // Filtros de importe
        total_desde: '',
        total_hasta: '',

        // Filtros de metros
        total_metros_desde: '',
        total_metros_hasta: '',
    },    
    objFindParamsMovimiento: {
        words_input: "Demko",
        modo: 3,
        buscar_en: 1,
        findedRows: 0,
    },
    objFilterParamsMovimiento: {//filtrar movimiento
        words_input: "10",
        modo: 3,
        buscar_en: 1,
        findedRows: 0,

        //params new
        arr_id_almacen: [],
        arr_id_cliente: [],
        fecha_desde: '',
        fecha_hasta: '',
        arr_canal_venta: [],
        arr_iva_incluido: [],
        arr_id_taquilla: [],
        arr_estado_pedido: [],
        arr_tipo_pago: [],
        arr_estado_pago: [],
        total_desde: '',
        total_hasta: '',
        total_metros_desde: '',
        total_metros_hasta: '',
        arr_canal_aviso: [],
    },        
    objFindParamsConcepto: {
        words_input: "Ingreso",
        modo: 3,
        buscar_en: 1,
        findedRows: 0,
    },
    objFindParamsConceptoSm: {
        words_input: "gasto",
        modo: 3,
        buscar_en: 1,
        findedRows: 0,
    },    
}

let obj_ajustes = {};
// obj_ajustes = JSON.parse(localStorage.getItem('obj_ajustes')) || structuredClone(obj_ajustes_def);


try {
    const local_obj_ajustes = JSON.parse(localStorage.getItem('obj_ajustes'));

    if (local_obj_ajustes && typeof local_obj_ajustes === 'object') {
        obj_ajustes = local_obj_ajustes;
    }else{
        obj_ajustes = structuredClone(obj_ajustes_def);//por defecto.
    }

} catch (err) {
    console.error('error al cargar obj_ajustes. error: ', err);
}





// Desestructuración para CREAR ( con let sin parentesis. no redeclarar). ejemplo: let {...} = obj_ajustes;
let {
    objFindParamsAlmacen,
    objFindParamsCliente,
    objFindParamsClienteSm,//buscar cliente en crear pedido
    objFindParamsProducto,
    objFindParamsServicio,
    objFindParamsBono,
    objFindParamsTarifa,
    objFindParamsTaquilla,
    objFindParamsPedido,
    objFindParamsPedidoSm, //buscar pedido
    objFilterParamsPedido, //filtrar pedido
    objFindParamsMovimiento,
    objFilterParamsMovimiento, //filtrar Movimiento
    objFindParamsConcepto,
    objFindParamsConceptoSm //buscar concepto

} = obj_ajustes;

localStorage.setItem('obj_ajustes', JSON.stringify(obj_ajustes));

//Block Activo
let BlockNameActive = localStorage.getItem('BlockNameActive') || 'almacenes';//default

//para pedidos
const arr_divs_permitidos = [
    'd_confirmado',
    'd_almacenes',
    'd_envio_gratis',
    'd_iva_incluido',
    'd_canal_venta',
    'd_canal_aviso',
    'd_tipo_servicio',
    'd_tipo_pago',
    'd_tipo_item',
    'd_tipo_movimiento',
    'd_tipo_concepto',
    'contenedor_tipos'
];

const arr_valores_permitidos = [
    'confirmado',
    'envio_gratis',
    'iva_incluido',
    'canal_venta',
    'canal_aviso',
    'tipo_servicio',
    'tipo_pago',
    'tipo_item',
    'tipo_movimiento',
    'tipo_concepto'
];

let iva_incluido_def = 0;//por defecto 'SIN IVA'

//new - como ejemplo
let pedido_def = {
    arr_items: [
        {
            tipo_item: 'producto',
            id: 1,
            nombre: 'DTF Textil',
            cantidad: 6,
            precio: 10,
            importe: 60
        },
        {
            tipo_item: 'bono',
            id: 2,
            nombre: 'Bono 5m',
            cantidad: 1,
            precio: 45,
            importe: 45
        },
        {
            tipo_item: 'servicio',
            id: 3,
            nombre: 'Envío Express',
            cantidad: 1,
            precio: 15,
            importe: 15
        }
    ],
    arr_pagos: [],

    subtotal: 0,
    iva_incluido: iva_incluido_def,
    iva_total: 0,
    total: 0,
    total_pagado: 0,
    saldo: 0,
    
    metros_producto: 0,
    metros_bono: 0,
    metros_bono_bonificados: 0,
    total_metros: 0,
    saldo_metros: 0,
};

let pedido = {
    arr_items: [],
    arr_pagos: [],
    subtotal: 0,
    iva_incluido: iva_incluido_def,
    iva_total: 0,
    total: 0,
    total_pagado: 0,
    saldo: 0,
    
    metros_producto: 0,
    metros_bono: 0,
    metros_bono_bonificados: 0,
    total_metros: 0,
    saldo_metros: 0,
};

let taquilla = {
    arr_pedidos: []
};

let cliente = {
    arr_precios_fijos: [],
    info_saldo_cliente: 'Sin información todavía...',
    info_saldo_metros_cliente: 'Para ver el desglose de los metros disponibles de cada bono, pincha en el nombre del producto correspondiente a continuación.',
}

let mensaje_whatsapp = 
`Hola. Su pedido ya esta listo para recoger. 
Te lo dejamos en las cajas fuertes que están en la entrada al local 
Taquilla: 1
Código: 1111B
Total: 30€
Girar el pestillo a la derecha para abrir y a la izquierda para bloquear. 
Puedes dejar el dinero dentro de la caja y bloquearla.
Gracias.
`;

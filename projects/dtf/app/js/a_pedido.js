//pedido
//=================================================================//
// start - F U N C T I O N S  
//=================================================================//
function addPedido(){
    console.log('=== function addPedido() ===');

    if(!id_almacen_uso){
        const aviso_text = `
            <p>No has seleccionado <b>Almacén de uso</b>.</p>
            <div class="btn btn_big" onclick="verAlmacenesAll('autoclose_aviso')">Seleccionar Almacenes de uso</div>
        `;
        showToast('warn', aviso_text, 50, 'center', true, 'Atención');
        return;
    }

    //permito construir modal con el formulario
    openModal('full', 'Crear Pedido', null, 'buildPedido', true, 'nuevo');
}

async function buildPedido(pedido_action = null){
    console.log('=== function buildPedido() ===');

    console.log('pedido_action: ', pedido_action);
    console.log('objPedido: ', objPedido);

    eid_bl_modalFullInner.innerHTML = '';//reset

    // Formato YYYY-MM-DD que necesita <input type="date">
    //const fechahora_hoy = new Date().toISOString().split("T")[0];
    const fechahora_hoy = fechaMySQLLocal('fecha_hora_corta');

    //campos de input
    let id_pedido_val = '';
    let id_almacen_val = '';
    let id_cliente_val = '';
    let id_taquilla_val = '';

    //cliente
    let nombre_val = '';
    let telefono_val = '';
    let codigo_cliente_val = '';
    
    let saldo_val = '';
    let saldo_text = '';

    //taquilla
    let t_nombre_val = '';
    let estado_taquilla_val = '';
    let codigo_apertura_val = '';
    
    let titulo_val = '';
    let comentario_val = '';

    let diaSemana_val = '';
    let fecha_pedido_val = fechahora_hoy;

    let fecha_bd = '';
    let fecha_val = '';//de '2026-10-18' a '18.10.2026'
    let hora_val = '';

    let canal_venta_val = 'whatsapp';// luego poner ''
    let canal_aviso_val = 'whatsapp';// luego poner ''

    let tipo_pago_val = 'normal';//por defecto 'normal'
    let estado_pago_val = 'pendiente';//por defecto 'pendiente'
    let estado_pedido_val = 'en_preparacion';//por defecto 'en_preparacion'

    let subtotal_val = '';
    let subtotal_text = '';

    let iva_incluido_val = 0;//por defecto 'Con IVA'//antes. ahora es 0
    let iva_total_val = '';
    let iva_total_text = '';

    let total_val = '';
    let total_text = '';
    
    let total_pagado_val = '';
    let total_pagado_text = '';


    let metros_producto_val = '';
    let metros_producto_text = '';

    let metros_bono_val = '';
    let metros_bono_text = '';

    let metros_bono_bonificados_val = '';
    let metros_bono_bonificados_text = '';

    let total_metros_val = '';
    let total_metros_text = '';

    let cantidad_pedido_items = 0;//por defecto. si los hay, se modifica
    let cantidad_pagos = 0;//por defecto. si los hay, se modifica

    //elemento de título en el top
    const p_mensaje = document.createElement('p');
    p_mensaje.className = 'mensaje';
        
    //otras vars
    let cl_id_pedido = 'd-none';//oculto
    let cl_d_subtotal = (iva_incluido_val) ? '' : 'd-none';//si iva_incluido = 1 => muestro, else => oculto
    let cl_d_iva_total = (iva_incluido_val) ? '' : 'd-none';//si iva_incluido = 1 => muestro, else => oculto
    
    let cl_d_metros_producto = '';
    let cl_d_metros_bono = '';
    let cl_d_metros_bono_bonificados = '';

    let cl_solo_ver = '';
    let cl_solo_ver_taquilla = '';
    let cl_solo_ver_pagos = '';
    let cl_solo_estados = '';
    let cl_wr_btns_editar_estado = '';//por defecto
    let attr_disabled = '';
    let cl_wr_saldo_cliente = 'd-none';//oculto por defecto. si es 'nuevo' se muestra
    let cl_d_limpiar_input = 'd-none';//oculto en 'ver' y 'eliminar' y muestro en 'editar'

    let contenedor;//general. se asigna luego  
    
    if(pedido_action == 'nuevo'){//si es nuevo pedido
        console.log('es pedido nuevo');

        //objAlmacenUso = objDataAlmacenes?.arr_data?.find(almacen => almacen.id_almacen == id_almacen_uso) || {};
        
        //almacen
        id_almacen = objAlmacenUso.id_almacen;
        id_almacen_val = objAlmacenUso.id_almacen;
        objAlmacen = await getDataAlmacenFromBd(id_almacen);//IMPORTANTE para cojer todos los datos necesarios
        console.log('objAlmacen: ', objAlmacen);

        id_pedido = null;//reset ya que se va a crear un id_pedido nuevo
        id_cliente = null;//reset ya que se va a crear un id_pedido nuevo
        objPedido = {};//reset
        objCliente = {};//reset para que no construya eid_datos_cliente_finded

        //reseteo pedido
        pedido = {
            arr_items: [],
            arr_pagos: [],
            subtotal: 0,
            iva_incluido: iva_incluido_def,//def -> 0
            iva_total: 0,
            total: 0,
            total_pagado: 0,
            saldo: 0,
            
            metros_producto: 0,
            metros_bono: 0,
            metros_bono_bonificados: 0,
            total_metros: 0,
            saldo_metros: 0,
        }

    }else{//si es: ver, editar, eliminar
        console.log('es pedido que se edita');
        
        if(!hay_id(id_pedido, 'id_pedido', 'buildPedido()')){
            const aviso_outer = document.createElement('div');
            aviso_outer.className = 'aviso_outer';
            aviso_outer.innerHTML = `
                <p class="p_aviso">No has seleccionado ningún pedido.</p>
                <p class="p_aviso">Crea un pedido pulsando "+".</p>
            `;
            openModal('center','Aviso Pedido',aviso_outer,'showAviso2');
            return; // <- se detiene aquí si no hay id_pedido
        }        

        id_pedido_val = objPedido.id_pedido;
        id_almacen_val = objPedido.id_almacen;
        id_cliente_val = objPedido.id_cliente;
        id_taquilla_val = objPedido.id_taquilla || '';

        //almacen
        id_almacen = objPedido.id_almacen;
        objAlmacen = await getDataAlmacenFromBd(id_almacen);//IMPORTANTE para cojer todos los datos necesarios
        console.log('objAlmacen: ', objAlmacen);

        // reasigno objeto de cliente según el cliente del pedido
        // objCliente = objDataClientes?.arr_data?.find(cliente => cliente.id_cliente == objPedido.id_cliente) || {};
        
        // en vez de cojer datos del objCliente de objDataClientes, 
        //cojo los datos del pedido directamente de la bd
        id_cliente = objPedido.id_cliente;
        objCliente = await getDataClienteFromBd(id_cliente);//IMPORTANTE para cojer todos los datos necesarios
        console.log('objCliente: ', objCliente);

        //cliente
        nombre_val = escaparHTML(objPedido.nombre) || '';
        telefono_val = escaparHTML(objPedido.telefono) || '--';
        codigo_cliente_val = escaparHTML(objPedido.codigo_cliente) || '(no asignado)';

        //saldo Cliente
        saldo_val = objCliente.saldo;
        saldo_text = `${saldo_val || 0} €`;
        
        //taquilla
        t_nombre_val = escaparHTML(objPedido.t_nombre);// 't_nombre' = 't.nombre' //el numero de taquilla
        estado_taquilla_val = escaparHTML(objPedido.estado_taquilla);
        codigo_apertura_val = objPedido.codigo_apertura;
    
        titulo_val = escaparHTML(objPedido.titulo) || '';
        comentario_val = escaparHTML(objPedido.comentario) || '';

        diaSemana_val = convertirToTitleCase(getDiaSemana(objPedido.fecha_pedido));
        fecha_pedido_val = fechaMySQLLocal('fecha_hora_corta', objPedido.fecha_pedido);

        fecha_bd = fechaMySQLLocal('solo_fecha', objPedido.fecha_pedido);
        fecha_val = convertirFecha(fecha_bd, 'ver','.');//de '2026-10-18' a '18.10.2026'
        hora_val = fechaMySQLLocal('solo_hora_corta', objPedido.fecha_pedido);

        // fecha_val = convertirFecha(objPedido.fecha_pedido, 'ver', '/');
                
        canal_venta_val = (objPedido.canal_venta) ? escaparHTML(objPedido.canal_venta) : '';
        canal_aviso_val = (objPedido.canal_aviso) ? escaparHTML(objPedido.canal_aviso) : '';

        tipo_pago_val = (objPedido.tipo_pago) ? escaparHTML(objPedido.tipo_pago) : '';
        estado_pago_val = (objPedido.estado_pago) ? escaparHTML(objPedido.estado_pago) : 'pendiente';
        estado_pedido_val = (objPedido.estado_pedido) ? escaparHTML(objPedido.estado_pedido) : 'en_preparacion';

        //------------------------------------------------------------
        // start - totales
        //------------------------------------------------------------
        subtotal_val = (objPedido.subtotal) ? objPedido.subtotal : '';
        subtotal_text = (objPedido.subtotal) ? `${subtotal_val} €` : '--';
                
        iva_incluido_val = objPedido.iva_incluido;
        iva_total_val = (objPedido.iva_total) ? objPedido.iva_total : '';
        iva_total_text = (objPedido.iva_total) ? `${iva_total_val} €` : '--';

        cl_d_subtotal = (iva_incluido_val) ? '' : 'd-none';
        cl_d_iva_total = (iva_incluido_val) ? '' : 'd-none';
                
        total_val = (objPedido.total) ? objPedido.total : '';
        total_text = (objPedido.total) ? `${total_val} €` : '--';

        total_pagado_val = (objPedido.total_pagado) ? objPedido.total_pagado : '';
        total_pagado_text = (objPedido.total_pagado) ? `${total_pagado_val} €` : '--';
        //------------------------------------------------------------
        // end - totales
        //------------------------------------------------------------

        //------------------------------------------------------------
        // start - totales metros
        //------------------------------------------------------------
        cl_d_metros_producto = (Number(objPedido.metros_producto) !== 0) ? '' : 'd-none';
        cl_d_metros_bono = (Number(objPedido.metros_bono) !== 0) ? '' : 'd-none';
        cl_d_metros_bono_bonificados = (Number(objPedido.metros_bono_bonificados) !== 0) ? '' : 'd-none';

        metros_producto_val = (objPedido.metros_producto) ? objPedido.metros_producto : 0;
        metros_producto_text = (objPedido.metros_producto) ? `${metros_producto_val} m` : '--';

        metros_bono_val = (objPedido.metros_bono) ? objPedido.metros_bono : 0;
        metros_bono_text = (objPedido.metros_bono) ? `${metros_bono_val} m` : '--';

        metros_bono_bonificados_val = (objPedido.metros_bono_bonificados) ? objPedido.metros_bono_bonificados : 0;
        metros_bono_bonificados_text = (objPedido.metros_bono_bonificados) ? `${metros_bono_bonificados_val} m` : '--';

        total_metros_val = (objPedido.total_metros) ? objPedido.total_metros : 0;
        total_metros_text = (objPedido.total_metros) ? `${total_metros_val} m` : '--';
        //------------------------------------------------------------
        // end - totales
        //------------------------------------------------------------


        if(objPedido.arr_items){
            pedido.arr_items = structuredClone(objPedido.arr_items);//aki imprescindible structuredClone() y no [...array_new]
            console.log('pedido.arr_items:', pedido.arr_items);

            pedido.total_pagado = Number(objPedido.total_pagado) || 0;
            pedido.saldo = Math.round((objPedido.total_pagado - objPedido.total) * 100) / 100;
        }
        
        if(objPedido.arr_pagos){
            pedido.arr_pagos = structuredClone(objPedido.arr_pagos);//aki imprescindible structuredClone() y no [...array_new]
            console.log('pedido.arr_pagos:', pedido.arr_pagos);
        }

        cantidad_pedido_items = pedido.arr_items.length;
        cantidad_pagos = pedido.arr_pagos.length;
    }

    //si es ver o editar, muestro id
    if(['ver','editar','editar_estados'].includes(pedido_action)){
        
        p_mensaje.innerHTML = `
            <span class="sp_id">
                <span>Id: <b class="c_green">${id_pedido}</b></span>
            </span>
        `;
        
        if(pedido_action == 'ver'){
            const wr_img_editar_en_ver = document.createElement('span');
            wr_img_editar_en_ver.className = 'wr_img_editar_en_ver';
            wr_img_editar_en_ver.innerHTML = `
                <img class="img_acts img_editar" src="./images/img_editar_white_24x24.png">
            `;
            p_mensaje.append(wr_img_editar_en_ver);           
        }
    }

    //solo clases aki
    switch (pedido_action) {
        case 'nuevo'://Nueva Pedido
            p_mensaje.innerHTML = `
                <span>Rellena los campos del formulario con los datos de un pedido <b class="c_blue">NUEVO</b>.</span>
            `;
            cl_d_limpiar_input = 'd-flex';//muestro porque es 'nuevo'
            if(id_cliente_val){
                cl_wr_saldo_cliente = 'd-flex';//muestro porque es 'nuevo' y hay cliente seleccionado
            }
            break;
        
        default:
        case 'ver'://Ver Pedido - FORMULARIO
            cl_id_pedido = '';//muestro
            cl_d_limpiar_input = 'd-none';//oculto porque es 'ver'
            cl_solo_ver = 'solo_ver';//permito solo ver y no manejar el click
            cl_solo_ver_taquilla = 'solo_ver';//permito solo ver y no manejar el click
            cl_solo_ver_pagos = 'solo_ver';//permito solo ver y no manejar el click
            break;

        case 'editar_estados'://Editar estados del Pedido - FORMULARIO
            cl_d_limpiar_input = 'd-none';//oculto porque es 'ver'
            cl_solo_ver = 'solo_ver';//permito solo ver y no manejar el click
            cl_solo_ver_taquilla = '';//permito solo ver y no manejar el click
            cl_solo_ver_pagos = '';//permito solo ver y no manejar el click
            cl_solo_estados = 'solo_estados';//permito solo ver y no manejar el click
            cl_wr_btns_editar_estado = 'wr_btns_editar_estado';//margin-top: -25px
            attr_disabled = 'disabled';//permito solo ver y no manejar el click
            break;

        case 'editar'://Editar Pedido - FORMULARIO
            cl_d_limpiar_input = 'd-flex';//muestro porque es 'editar'
            break;

        case 'eliminar'://Eliminar Pedido - SM => SMALL - vista
            //console.log('(editar) --- arr_lista_bucle: ', arr_lista_bucle);
            cl_id_pedido = '';//muestro
            cl_d_limpiar_input = 'd-none';//oculto porque es 'eliminar'
            break;
    }
    


    //Descripción si hay
    let titulo_detalles = '';
    if(titulo_val){
        titulo_detalles = document.createElement('div');
        titulo_detalles.className = 's_detalles ';
        titulo_detalles.innerHTML = `
            <p class="p_titulo" onclick="hideShowBlock('l_notes_detalles_sm');">Título</p>
            <p id="l_notes_detalles_sm" class="texto_norm t_big" style="display: block;">
                <span class="detalles_inner">            
                    <span class="linea_fx ">
                        <span>${titulo_val}</span>
                    </span>
                </span><!--/.detalles_inner-->
            </p>
        `;
    }


    //Descripción si hay
    let comentario_detalles = '';
    if(comentario_val){
        comentario_detalles = document.createElement('div');
        comentario_detalles.className = 's_detalles ';
        comentario_detalles.innerHTML = `
            <p class="p_titulo" onclick="hideShowBlock('l_notes_detalles_sm');">Comentario</p>
            <p id="l_notes_detalles_sm" class="texto_norm t_big" style="display: block;">
                <span class="detalles_inner">            
                    <span class="linea_fx ">
                        <span>${comentario_val}</span>
                    </span>
                </span><!--/.detalles_inner-->
            </p>
        `;
    }

    //Botones ELIMINAR - SM
    const wr_btns_eliminar = document.createElement('div');
    wr_btns_eliminar.className = 'wr_btns_eliminar';
    wr_btns_eliminar.innerHTML = `
        <button class="btn btn_big btn_eliminar" type="button" onclick="deletePedido(event);">Eliminar Pedido DEFINITIVAMENTE</button>
    `;

    

    //para ELIMINAR
    const contenedor_pedido_sm = document.createElement('div'); 
    contenedor_pedido_sm.id = 'contenedor_pedido_sm';
    contenedor_pedido_sm.className = 'contenedor_form_sm';
    contenedor_pedido_sm.innerHTML = `                    
        <div class="s_detalles">
            <p class="p_titulo" onclick="hideShowBlock('l_titulo_detalles_sm');">
                Pedido <span class="f_r ${cl_id_pedido}">id: ${id_pedido_val}</span>
            </p>    
            <p id="l_titulo_detalles_sm" class="texto_norm t_big" style="display: block;">
                <span class="detalles_inner">
                    <span class="linea_fx">
                        <span class="cl_campo">Fecha:</span>
                        <span>${diaSemana_val} ${fecha_val}</span>
                    </span>
                    <span class="linea_fx">
                        <span class="cl_campo">Hora:</span>
                        <span>${hora_val}</span>
                    </span>
                </span><!--/.detalles_inner-->
            </p>


            <p class="p_titulo" onclick="hideShowBlock('l_titulo_detalles_sm2');">
                Cliente <span class="f_r">id: ${id_cliente_val}</span>
            </p>
            <p id="l_titulo_detalles_sm2" class="texto_norm t_big" style="display: block;">
                <span class="detalles_inner">
                    <span class="linea_fx ${!nombre_val ? 'd-none' : ''}">
                        <span class="cl_campo">Nombre:</span>
                        <span>${nombre_val}. </span>
                    </span>
                    <span class="linea_fx ${!telefono_val ? 'd-none' : ''}">
                        <span class="cl_campo">Teléfono:</span>
                        <span>${telefono_val}. </span>
                    </span>
                </span><!--/.detalles_inner-->
            </p>

            <p class="p_titulo" onclick="hideShowBlock('l_titulo_detalles_sm3');">
                Totales 
            </p>
            <p id="l_titulo_detalles_sm3" class="texto_norm t_big" style="display: block;">
                <span class="detalles_inner">
                    <span class="linea_fx ${!subtotal_val ? 'd-none' : ''}">
                        <span class="cl_campo">Subtotal:</span>
                        <span>${subtotal_text}</span>
                    </span>
                    <span class="linea_fx ${!iva_total_val ? 'd-none' : ''}">
                        <span class="cl_campo">IVA total:</span>
                        <span>${iva_total_text}</span>
                    </span>
                    <span class="linea_fx ${!total_val ? 'd-none' : ''}">
                        <span class="cl_campo">Total:</span>
                        <span>${total_text}</span>
                    </span>
                </span><!--/.detalles_inner-->
            </p>            
        </div>        

        ${(titulo_val) ? titulo_detalles.outerHTML : '' }
        ${(comentario_val) ? comentario_detalles.outerHTML : '' }
        
        ${(pedido_action == 'eliminar') ? wr_btns_eliminar.outerHTML : '' }
    `;
    
    //Botones de FORMULARIO
    const wr_btns_form = document.createElement('div');
    wr_btns_form.className = `wr_btns_form ${cl_wr_btns_editar_estado}`;
    wr_btns_form.innerHTML = `
        <button id="btn_ResetForm" class="btn btn_big" type="reset">Limpiar</button>
        <button id="btn_GuardarForm" class="btn btn_big" on-click="guardarPedido(event)">Guardar</button>
    `;

    //FORMULARIO
    const form_pedido = document.createElement('div');
    form_pedido.id = 'form_pedido';
    form_pedido.innerHTML = `
        <div class="form_container">
            <form>
                
                <!-- titulo -->
                ${p_mensaje.outerHTML}


                <!-- id_almacen -->
                <div class="form_group wr_input_general">
                    <label class="lab_varios_btns">Almacen de uso</label>
                    <div id="d_almacen_uso" class="wr_varios_btns ">
                        <div class="dbtn active w_100 cursor_def">${objAlmacen?.nombre || '(almacén no asignado)'}</div>
                    </div>
                    <input id="id_almacen" type="hidden" name="id_almacen" value="${id_almacen_val}">    
                </div>
                <!-- /id_almacen -->


                
                <!-- buscar cliente -->
                <div class="wr_buscar_cliente d_buscar_by_id ${cl_solo_ver}">

                    <div class="wr_bl_buscar_head">
                        <h5>Cliente</h5>
                        <div class="wr_lupa_ojo">
                            <div id="lupa_buscar_cliente" class="wr_btn_lupa wr_btn_img ${cl_solo_estados}">
                                <img class="btn_img" src="./images/search_zoom_icon_white.svg">
                            </div>
                            <div id="ojo_ver_cliente" class="wr_btn_ojo wr_btn_img ${cl_solo_estados}">
                                <img class="btn_img" src="./images/img_ver_white_24x24.png">
                            </div>
                        </div>
                    </div>

                    <div id="datos_cliente_finded" class="reg_selected">
                        <!-- aki se pintan los datos del cliente vinculado -->
                    </div>

                    <input id="id_cliente" type="hidden" name="id_cliente" value="${id_cliente_val}">
                </div>
                <!-- /buscar cliente -->


                <!-- saldo_metros del Cliente -->
                <div id="wr_saldo_metros" class="wr_sel_opt_estado">
                    <h5>
                        <span>Saldo metros del Cliente:</span>
                        <div class="d_info_sm" onclick="showInfo('cliente_saldo_metros');">i</div>
                    </h5>

                    <div id="contenedor_saldo_metros_cliente" class="bl_totales">
                        <div class="bl_totales_inner">
                            <!-- aki divs de saldo metros por producto -->
                        </div>
                    </div>
                </div>
                <!-- /saldo_metros del Cliente -->                


                <!-- fecha_pedido -->
                <div class="form_group wr_input_general">
                    <input type="datetime-local" id="fecha_pedido" name="fecha_pedido" required="" placeholder=" " value="${fecha_pedido_val}" ${attr_disabled}>
                    <label for="fecha_pedido">Fecha de pedido</label>
                </div>
                <!-- /fecha_pedido -->


                <!-- canal_venta -->
                <div class="form_group wr_input_general ${cl_solo_estados}">
                    <label class="lab_varios_btns">Canal de venta</label>
                    <div id="d_canal_venta" class="wr_varios_btns ${cl_solo_ver}">
                        <div class="dbtn" data-value="whatsapp">WhatsApp</div>
                        <div class="dbtn" data-value="mail">Mail</div>
                        <div class="dbtn" data-value="web">Web</div>
                    </div>
                    <input id="canal_venta" type="hidden" name="canal_venta" value="${canal_venta_val}"> 
                </div>
                <!-- /canal_venta -->                


                <!-- Tipo de item -->
                <div id="wr_tipo_items" class="wr_sel_opt_estado ${cl_solo_ver} ${cl_solo_estados}">

                    <h5>Tipo de item</h5>
                    <div id="d_tipo_item" class="wr_varios_btns ${cl_solo_ver}">
                        <div class="dbtn active" data-value="producto">Producto</div>
                        <div class="dbtn" data-value="bono">Bono</div>
                        <div class="dbtn" data-value="servicio">Servicio</div>
                    </div>

                    <div id="contenedor_tipos">
                    
                        <div id="contenedor_select_producto" class="todos_items active ${cl_solo_ver}" data-value="producto">
                            <!-- aki se meten los productos de bd -->
                        </div>

                        <div id="contenedor_select_bono" class="todos_items ${cl_solo_ver}" data-value="bono">
                            <!-- aki se meten los bonos de bd -->
                        </div>

                        <div id="contenedor_select_servicio" class="todos_items ${cl_solo_ver}" data-value="servicio">
                            <!-- aki se meten los servicios de bd -->
                        </div>

                    </div> 

                </div>
                <!-- /Tipo de item -->


                <!-- items_pedido -->
                <div id="wr_items_pedido" class="wr_sel_opt_estado ${cl_solo_ver}">
                    <h5>Lista de artículos de pedido</h5>

                    <div id="contenedor_lista_items" class="">
                        <!-- aki divs de items de pedido seleccionados -->
                        <div class="prim ${cantidad_pedido_items ? 'd-none' : 'd-block'}">
                            Lista de elementos de pedido vacia.
                        </div>
                    </div>
                   
                    <div id="contenedor_totales_metros" class="bl_totales">
                        <div class="bl_totales_inner">
                            <div class="row_tot d_metros_producto ${cl_d_metros_producto}">
                                <span>Metros producto:</span> 
                                <span class="sp_metros_producto">${metros_producto_val || '0'} m</span>
                            </div>
                            <div class="row_tot d_metros_bono ${cl_d_metros_bono}">
                                <span>Metros bono:</span> 
                                <span class="sp_metros_bono">${metros_bono_val || '0'} m</span>
                            </div>
                            <div class="row_tot d_metros_bono_bonificados ${cl_d_metros_bono_bonificados}">
                                <span>Metros bono bonificados:</span> 
                                <span class="sp_metros_bono_bonificados">${metros_bono_bonificados_val || '0'} m</span>
                            </div>
                            <div class="row_tot d_total_metros">
                                <span>Total metros:</span> 
                                <span class="sp_total_metros">${total_metros_val || '0'} m</span>
                            </div>
                        </div>
                    </div>
                    
                    <div id="contenedor_totales" class="bl_totales">
                        <div class="bl_totales_inner">
                            <div class="row_tot d_subtotal ${cl_d_subtotal}">
                                <span>Subtotal:</span> 
                                <span class="sp_subtotal">${subtotal_val || '0.00'} €</span>
                            </div>
                            <div class="row_tot d_iva_total ${cl_d_iva_total}">
                                <span>IVA Total:</span> 
                                <span class="sp_iva_total">${iva_total_val || '0.00'} €</span>
                            </div>
                            <div class="row_tot d_total">
                                <span>Total:</span> 
                                <span class="sp_total">${total_val || '0.00'} €</span>
                            </div>
                        </div>
                    </div>

                    <input id="metros_producto" type="hidden" name="metros_producto" value="${metros_producto_val}">
                    <input id="metros_bono" type="hidden" name="metros_bono" value="${metros_bono_val}">
                    <input id="metros_bono_bonificados" type="hidden" name="metros_bono_bonificados" value="${metros_bono_bonificados_val}">
                    <input id="total_metros" type="hidden" name="total_metros" value="${total_metros_val}">

                    <input id="subtotal" type="hidden" name="subtotal" value="${subtotal_val}">
                    <input id="iva_total" type="hidden" name="iva_total" value="${iva_total_val}">
                    <input id="total" type="hidden" name="total" value="${total_val}">
                    
                </div>
                <!-- /items_pedido -->


                <!-- iva_incluido -->
                <div class="form_group wr_input_general ${cl_solo_estados}">
                    <label class="lab_varios_btns">Iva incluido</label>
                    <div id="d_iva_incluido" class="wr_varios_btns ${cl_solo_ver}">
                        <div class="dbtn dbtn_no" data-value="0">Sin IVA</div>
                        <div class="dbtn dbtn_si" data-value="1">Con IVA</div>
                    </div>
                    <input id="iva_incluido" type="hidden" name="iva_incluido" value="${iva_incluido_val}"> 
                </div>
                <!-- /iva_incluido -->


                <!-- taquilla asignada -->
                <div id="wr_taquilla_asignada" class="wr_sel_opt_estado ${cl_solo_ver_taquilla}">
                    <h5>Taquilla</h5>

                    <input id="id_taquilla" type="hidden" name="id_taquilla" value="${id_taquilla_val}">

                    <div id="contenedor_una_taquilla_asignada">
                        <!-- aki se mete la taquilla asignada si hay -->
                    </div>

                    <div id="outer_asignar_taquilla" class="${cl_solo_ver_taquilla}">
                                        
                        <div id="dbtn_asignar_taquilla" class="btn btn_big" onclick="toggleContenedor('contenedor_taquillas_asignar', 'dbtn_asignar_taquilla', 'grid')">Mostrar taquillas</div>
                    
                        <div id="contenedor_taquillas_asignar" class="todos_taq grid_container d-none">
                            <!-- aki divs taquillas para asignar -->
                        </div>

                    </div>
                </div>
                <!-- /taquilla asignada -->


                <!-- estado_pedido -->
                <div id="wr_estado_pedido" class="wr_sel_opt_estado ${estado_pedido_val}">
                    <h5>Estado de pedido</h5>
                    <select id="estado_pedido" class="sel_opt_find">
                        <option value="en_preparacion">En preparación</option>
                        <option value="impreso">Impreso</option>
                        <option value="en_oficina">En oficina</option>
                        <option value="en_taquilla">En taquilla</option>
                        <option value="entregado">Entregado</option>
                    </select>
                </div>
                <!-- /estado_pedido -->


                <!-- tipo_pago -->
                <div class="form_group wr_input_general ${cl_solo_estados}">
                    <label class="lab_varios_btns">Tipo de pago</label>
                    <div id="d_tipo_pago" class="wr_varios_btns ${cl_solo_ver}">
                        <div class="dbtn" data-value="normal">Normal</div>
                        <div class="dbtn" data-value="recurrente">Recurrente</div>
                    </div>
                    <input id="tipo_pago" type="hidden" name="tipo_pago" value="${tipo_pago_val}"> 
                </div>
                <!-- /tipo_pago -->                
                
                
                <!-- wr_pagos -->
                <div id="wr_pagos" class="wr_sel_opt_estado ${cl_solo_ver_pagos}">
                    <h5>
                        <span>Pagos:</span>
                        <div class="d_info_sm" onclick="showInfo('pagos')">i</div>                    
                    </h5>                   
                    <div id="contenedor_pagos" class="bl_totales">
                        <div class="bl_totales_inner">
                            <!-- aki los pagos fracionados -->
                            <div class="prim">No existen pagos del pedido. Para añadir uno pulsa <b>+</b>.</div>                        
                        </div>
                    </div>
                    
                    <div class="wr_pago_plus">
                        <div id="btn_pago_plus" class="btn btn_plus">+</div>
                    </div>
                </div>
                <!-- wr_pagos -->


                <!-- estado_pago -->
                <div id="wr_estado_pago" class="wr_sel_opt_estado ${estado_pago_val}">
                    <h5 id="h5_estado_pago" class="h5_flex">
                        <span>Estado de pago:</span>
                        <span id="estado_pago_text">Pendiente</span>
                    </h5>
                    <input id="estado_pago" type="hidden" name="estado_pago" value="${estado_pago_val}"> 
                </div>
                <!-- /estado_pago -->                


                <!-- Saldo del pedido -->
                <div id="wr_saldo_pedido" class="wr_sel_opt_estado ${cl_solo_ver}">
                    <h5>
                        <span>Saldo del pedido:</span>
                        <div class="d_info_sm" onclick="showInfo('pedido')">i</div>
                    
                    </h5>                   
                    <div id="contenedor_pago" class="bl_totales">
                        <div class="bl_totales_inner">
                            <div class="row_tot d_total">
                                <span>Total del pedido:</span> 
                                <span class="sp_importe_total">-- €</span>
                            </div>
                            <div class="row_tot d_pagado">
                                <span>Total pagado:</span> 
                                <span class="sp_total_pagado">-- €</span>
                            </div>
                            <div class="row_tot d_saldo d_saldo">
                                <span class="sp_title_saldo">Saldo:</span> 
                                <span class="sp_saldo">-- €</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Saldo del pedido -->


                <!-- Saldo del Cliente -->
                <div id="wr_saldo_cliente" class="wr_sel_opt_estado ${cl_wr_saldo_cliente} ${cl_solo_ver} ${cl_solo_estados}">
                    <h5>
                        <span>Saldo del Cliente:</span>
                        <div class="d_info_sm" onclick="showInfo('cliente');">i</div>                    
                    </h5>
                    <div id="contenedor_saldo_cliente" class="bl_totales">
                        <div class="bl_totales_inner">
                            <div class="row_tot d_saldo_actual">
                                <span>Saldo actual:</span> 
                                <span class="sp_saldo_actual">-- €</span>
                            </div>
                            <div class="row_tot d_saldo_pedido">
                                <span>Saldo del pedido:</span> 
                                <span class="sp_saldo_pedido">-- €</span>
                            </div>
                            <div class="row_tot d_saldo d_saldo_new">
                                <span>Saldo nuevo (al guardar este pedido):</span> 
                                <span class="sp_saldo_new">-- €</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Saldo del Cliente -->


                <!-- canal_aviso -->
                <div class="form_group wr_input_general ${cl_solo_estados}">
                    <label class="lab_varios_btns">Canal de aviso</label>
                    <div id="d_canal_aviso" class="wr_varios_btns ${cl_solo_ver}">
                        <div class="dbtn" data-value="whatsapp">WhatsApp</div>
                        <div class="dbtn" data-value="mail">Mail</div>
                        <div class="dbtn d-none" data-value="sms">SMS</div>
                    </div>
                    <input id="canal_aviso" type="hidden" name="canal_aviso" value="${canal_aviso_val}"> 
                </div>
                <!-- /canal_aviso -->               

                
                <!-- titulo -->
                <div class="form_group wr_input_general ${cl_solo_ver}">
                    <div class="d_limpiar_input ${cl_d_limpiar_input}" onclick="limpiarInput('#titulo')">
                        <img src="images/x_white.png">
                    </div>
                    <input id="titulo" type="text" name="titulo" required="" placeholder=" "  ${attr_disabled} value="${titulo_val}">
                    <label for="titulo">Título</label>
                </div>
                <!-- /titulo -->


                <!-- comentario -->
                <div class="form_group ${cl_solo_estados}">
                    <div class="d_limpiar_input ${cl_d_limpiar_input}" onclick="limpiarInput('#comentario')">
                        <img src="images/x_white.png">
                    </div>
                    <textarea id="comentario" name="comentario" rows="4" required="" placeholder=" ">${comentario_val}</textarea>
                    <label class="lab_textarea" for="comentario">Comentario</label>
                </div>
                <!-- /comentario -->


                ${ (['nuevo','editar','editar_estados'].includes(pedido_action)) ? wr_btns_form.outerHTML : '' }

            </form>
        </div>     
    `;
    
    //=============================================================================//
    //start - definiciones 
    //=============================================================================//

    
    //tipo_item // no se guarda en bd. solo para seleccionar concepto_venta para items_pedido
    const eid_d_tipo_item = form_pedido.querySelector('#d_tipo_item');
    
    //buscar_cliente
    const eid_datos_cliente_finded = form_pedido.querySelector('#datos_cliente_finded');
    const eid_lupa_buscar_cliente = form_pedido.querySelector('#lupa_buscar_cliente');
    const eid_ojo_ver_cliente = form_pedido.querySelector('#ojo_ver_cliente');
    const input_id_cliente = form_pedido.querySelector('#id_cliente');
    
    //taquilla
    const input_id_taquilla = form_pedido.querySelector('#id_taquilla');
    const eid_contenedor_una_taquilla_asignada = form_pedido.querySelector('#contenedor_una_taquilla_asignada');
    const eid_contenedor_taquillas_asignar = form_pedido.querySelector('#contenedor_taquillas_asignar');
    
    //tipo de item para seleccionar
    const eid_contenedor_tipos = form_pedido.querySelector('#contenedor_tipos');
    const eid_contenedor_select_producto = form_pedido.querySelector('#contenedor_select_producto');
    const eid_contenedor_select_bono = form_pedido.querySelector('#contenedor_select_bono');
    const eid_contenedor_select_servicio = form_pedido.querySelector('#contenedor_select_servicio');
    const eid_contenedor_lista_items = form_pedido.querySelector('#contenedor_lista_items');
    
    const eid_d_iva_incluido = form_pedido.querySelector('#d_iva_incluido');
    const eid_d_canal_venta = form_pedido.querySelector('#d_canal_venta');
    const eid_d_canal_aviso = form_pedido.querySelector('#d_canal_aviso');

    //estado_pedido
    const eid_wr_estado_pedido = form_pedido.querySelector('#wr_estado_pedido');
    const select_estado_pedido = form_pedido.querySelector('#estado_pedido');
    
    //tipo_pago
    const eid_d_tipo_pago = form_pedido.querySelector('#d_tipo_pago');
           
    //estado_pago
    const eid_wr_estado_pago = form_pedido.querySelector('#wr_estado_pago');
    const input_estado_pago = form_pedido.querySelector('#estado_pago');
    
    //pagos
    const eid_wr_pagos = form_pedido.querySelector('#wr_pagos');
    const contenedor_pagos = form_pedido.querySelector('#contenedor_pagos');
    const eid_wr_pago_plus = form_pedido.querySelector('#wr_pago_plus');
    const eid_btn_pago_plus = form_pedido.querySelector('#btn_pago_plus');

    const eid_contenedor_saldo_metros_cliente = form_pedido.querySelector('#contenedor_saldo_metros_cliente');
    
    //=============================================================================//
    //start - funciones de form. 
    //=============================================================================//

    //pinto datos del cliente vinculado si hay
    //si no hay id_cliente, entonces objCliente es {} lo que es correcto para la función
    pintDatosClienteFinded(eid_datos_cliente_finded, objCliente, input_id_cliente);

    //pinto el saldo metros del cliente por producto
    pintSaldoMetrosEnContenedor(eid_contenedor_saldo_metros_cliente, id_cliente_val);
        

    eid_lupa_buscar_cliente.onclick = (e) => {
        console.log('eid_lupa_buscar_cliente.onclick');
        buildModalBuscarCliente(input_id_cliente);
    }
    
    eid_ojo_ver_cliente.onclick = () => {
        verCliente(input_id_cliente.value);
    }    
    
    let tipo_item_anterior_val = 'producto';//por defecto
    eid_d_tipo_item.onclick = (e) => {
        console.log('e.currentTarget: ', e.currentTarget);
        console.log('e.target: ', e.target);

        const contenedor_dbtns = e.currentTarget;
        const btn = e.target;

        if(contenedor_dbtns.classList.contains('solo_ver')){
            return;//no dejo cambiar el valor si es form_ver
        }

        const tipo_item_val = btn.dataset.value;

        if(tipo_item_val == tipo_item_anterior_val){
            console.log('es el click sobre el mismo valor. no hago nada');
            return;
        }

        pintDivSelected('d_tipo_item', eid_d_tipo_item, tipo_item_val);
        pintDivSelected('contenedor_tipos', eid_contenedor_tipos, tipo_item_val, 'todos_items');

        tipo_item_anterior_val = tipo_item_val;
    }

    //btn añadir pago nuevo
    eid_btn_pago_plus.onclick = (e) => {
        if(eid_wr_pagos.classList.contains('solo_ver')){
            return;//no dejo cambiar el valor si es form_ver
        }
        buildModalPago(pedido_action);//aki solo añadir pago nuevo
    }
        
    //=============================================================================//
    //start - creo y pinto elementos:  productos, bonos, servicios. 
    //les asigno eventos click para añadir items al pedido
    //=============================================================================//

    // PRODUCTOS
    crearItemsSelector({
        tipo_item: 'producto',
        datos: objDataProductos?.arr_data,
        contenedor: eid_contenedor_select_producto,
        contenedor_lista_items: eid_contenedor_lista_items,
        clase: 'd_producto',
        campoId: 'id_producto',
        campoPrecio: 'precio_venta',
        mostrarCantidad: () => '1 m'
    });


    // BONOS
    crearItemsSelector({
        tipo_item: 'bono',
        datos: objDataBonos?.arr_data,
        contenedor: eid_contenedor_select_bono,
        contenedor_lista_items: eid_contenedor_lista_items,
        clase: 'd_bono',
        campoId: 'id_bono',
        campoPrecio: 'precio',
        mostrarCantidad: obj => `${obj.cantidad} m`,
    });


    // SERVICIOS
    crearItemsSelector({
        tipo_item: 'servicio',
        datos: objDataServicios?.arr_data,
        contenedor: eid_contenedor_select_servicio,
        contenedor_lista_items: eid_contenedor_lista_items,
        clase: 'd_servicio',
        campoId: 'id_servicio',
        campoPrecio: 'precio',
        mostrarCantidad: () => '' //por defecto no muestro cantidad en servicios. obvio que es '1'
    });

    //=============================================================================//
    //end - creo y pinto elementos:  productos, bonos, servicios. 
    //=============================================================================//


    if(cantidad_pedido_items){
        
        //ordenar por tipo_item
        const orden = {
            producto: 1,
            bono: 2,
            servicio: 3
        };
        
        pedido.arr_items.sort((a, b) =>
            orden[a.tipo_item] - orden[b.tipo_item]
        );

        //Recorrer los artículos de pedido
        pedido.arr_items.forEach(item => {

            console.log('item:', item);
        
            // Crear el artículo del pedido
            const item_pedido = {
                tipo_item: item.tipo_item,
                id: item.id,
                nombre: item.nombre,
                cantidad: item.cantidad,
                cantidad_metros: Number(item.cantidad_metros),
                cantidad_metros_bonificada: Number(item.cantidad_metros_bonificada),
                calc_cantidad_metros: Number(item.calc_cantidad_metros),
                calc_cantidad_metros_bonificada: Number(item.calc_cantidad_metros_bonificada),
                precio: Number(item.precio),
                importe: Number(item.importe)
            };
        
            // Crear elemento DOM
            const div_item = crearDivItem(item_pedido);
        
            // Eliminar mensaje de lista vacía, si existe
            eid_contenedor_lista_items.querySelector('.prim')?.remove();
        
            // Añadir artículo a la lista
            eid_contenedor_lista_items.append(div_item);        
        }); 
        
        calcularTotal();
        
    }


    if(cantidad_pagos){
        pintPagosEnContenedor(contenedor_pagos, pedido_action);        
        calcularPagos();
        calcularTotal();
    }
 

    if(id_taquilla_val){
        //creo kvadrat de taquilla asignada
        const eid_d_taq_asignada = crearTaquillaAsignada(id_taquilla_val, t_nombre_val, estado_taquilla_val, codigo_apertura_val);
        eid_contenedor_una_taquilla_asignada.append(eid_d_taq_asignada);
    }else{
        const d_prim = document.createElement('div');
        d_prim.className = 'prim';
        d_prim.textContent = '(no asignada)';
        eid_contenedor_una_taquilla_asignada.append(d_prim);
    }


    //filtro taquillas por id_almacen //test
    objDataTaquillasByAlmacen.arr_data = objDataTaquillas?.arr_data?.filter(taq => taq.id_almacen == id_almacen);


    if(eid_contenedor_taquillas_asignar){

        eid_contenedor_taquillas_asignar.innerHTML = '';//reset

        if(objDataTaquillasByAlmacen?.arr_data.length > 0){
            
            let cl_grid_almacen = '';

            if([1,2].includes(id_almacen)){
                cl_grid_almacen = obj_classes_almacen_grid[id_almacen];//grid_a,grid_f
            }else{
                cl_grid_almacen = obj_classes_almacen_grid['default'];//grid_o
            }
    
            eid_contenedor_taquillas_asignar.classList.add(cl_grid_almacen);
            
            objDataTaquillasByAlmacen.arr_data.forEach(objTaquilla => {

                let cl_mismo_cliente = (objTaquilla.id_cliente == objPedido.id_cliente) ? 'mismo_cliente' : '';
                let cl_estado_taquilla = (objTaquilla.estado_taquilla) ? objTaquilla.estado_taquilla : '';

                //div de cada taquilla de los 20 para seleccionar
                const d_taq = document.createElement('div');    
                d_taq.className = `d_taq ${cl_mismo_cliente} ${cl_estado_taquilla}`; 
                d_taq.dataset.id_taquilla = objTaquilla.id_taquilla; 
                d_taq.dataset.id_cliente = objTaquilla.id_cliente; 
                d_taq.dataset.t_nombre = objTaquilla.nombre;//es el numero de taquilla
                d_taq.dataset.estado_taquilla = objTaquilla.estado_taquilla;
                d_taq.dataset.codigo_apertura = objTaquilla.codigo_apertura;
                d_taq.textContent = objTaquilla.nombre;//es el numero de taquilla

                d_taq.onclick = (e) => {
                    console.log('d_taq.onclick');

                    //si la taquilla no está ocupado o si tiene 'mismo_cliente', la permito seleccionar
                    if(
                        !d_taq.classList.contains('ocupado') || 
                        d_taq.classList.contains('mismo_cliente')                    
                    ){
                        eid_contenedor_una_taquilla_asignada.innerHTML = '';//reset

                        const id_taquilla = d_taq.dataset.id_taquilla;
                        const t_nombre = d_taq.dataset.t_nombre;
                        const estado_taquilla = d_taq.dataset.estado_taquilla;
                        const codigo_apertura = (d_taq.dataset.codigo_apertura == 'null') ? null : d_taq.dataset.codigo_apertura;
    
                        const taq_asignada_new = crearTaquillaAsignada(id_taquilla, t_nombre, estado_taquilla, codigo_apertura);
                        eid_contenedor_una_taquilla_asignada.append(taq_asignada_new);
                        
                        input_id_taquilla.value = objTaquilla.id_taquilla;
                        
                        //oculto taquillas
                        ocultarContenedor('contenedor_taquillas_asignar', 'dbtn_asignar_taquilla', 'grid');
    
                    }else{//taquilla ocupada

                        //si la taquilla es del mismo cliente, la permito seleccionar
                        if(objTaquilla?.id_cliente == objPedido.id_cliente){
                            alert('es el mismo cliente. permito asignar.');

                        }else{//si es otro cliente, no le dejo seleccionar
                            const aviso_text = `
                                <p>Taquilla ocupada por otro cliente.</p> 
                                <p>No se puede asignar.</p> 
                                <p>Selecciona una taquilla libre o una taquilla ocupada por el mismo cliente <b>${objCliente.nombre}</b>.</p>
                            `;

                            showToast('warn', aviso_text, 50, 'center', true, 'Atención');
                        }
                    }
                } 
    
                eid_contenedor_taquillas_asignar.append(d_taq);
            });       
    
            if(id_almacen == 1){//Alcorcón (51 taquillas)
                addDivsInvisible(eid_contenedor_taquillas_asignar, '.d_taq');
            }

        }else{

            const d_prim = document.createElement('div');
            d_prim.className = 'prim';
            d_prim.innerHTML = `
                <span>Almacen <b>${objAlmacenUso.nombre}</b> no tiene taquillas. <br>Selecciona otro almacén o añade taquillas al dicho almacén.</span>
            `;
            eid_contenedor_taquillas_asignar.append(d_prim);

        }
        
    }   


    let iva_incluido_anterior_val = iva_incluido_val;//por defecto

    //iva_incluido
    eid_d_iva_incluido.onclick = (e) => {
        //console.log('e.currentTarget: ', e.currentTarget);
        //console.log('e.target: ', e.target);

        const contenedor_dbtns = e.currentTarget;
        const btn = e.target;

        if(contenedor_dbtns.classList.contains('solo_ver')){
            return;//no dejo cambiar el valor si es form_ver
        }

        const iva_incluido_val = btn.dataset.value;

        if(iva_incluido_val == iva_incluido_anterior_val){
            console.log('es el click sobre el mismo valor. no hago nada');
            return;
        }
        meterValor('iva_incluido', eid_d_iva_incluido, iva_incluido_val);
        pintDivSelected('d_iva_incluido', eid_d_iva_incluido, iva_incluido_val);

        iva_incluido_anterior_val = iva_incluido_val;
    }
    //al cargar el formulario
    meterValor('iva_incluido', eid_d_iva_incluido, iva_incluido_val);
    pintDivSelected('d_iva_incluido', eid_d_iva_incluido, iva_incluido_val);   


    let canal_venta_anterior_val = canal_venta_val;//por defecto

    //canal_venta
    eid_d_canal_venta.onclick = (e) => {
        //console.log('e.currentTarget: ', e.currentTarget);
        //console.log('e.target: ', e.target);

        const contenedor_dbtns = e.currentTarget;
        const btn = e.target;

        if(contenedor_dbtns.classList.contains('solo_ver')){
            return;//no dejo cambiar el valor si es form_ver
        }

        const canal_venta_val = btn.dataset.value;

        if(canal_venta_val == canal_venta_anterior_val){
            console.log('es el click sobre el mismo valor. no hago nada');
            return;
        }
        meterValor('canal_venta', eid_d_canal_venta, canal_venta_val);
        pintDivSelected('d_canal_venta', eid_d_canal_venta, canal_venta_val);

        canal_venta_anterior_val = canal_venta_val;
    }
    //al cargar el formulario
    pintDivSelected('d_canal_venta', eid_d_canal_venta, canal_venta_val);


    let canal_aviso_anterior_val = canal_aviso_val;//por defecto

    //canal_aviso
    eid_d_canal_aviso.onclick = (e) => {
        console.log('e.currentTarget: ', e.currentTarget);
        console.log('e.target: ', e.target);

        const contenedor_dbtns = e.currentTarget;
        const btn = e.target;

        if(contenedor_dbtns.classList.contains('solo_ver')){
            return;//no dejo cambiar el valor si es form_ver
        }

        const canal_aviso_val = btn.dataset.value;

        if(canal_aviso_val == canal_aviso_anterior_val){
            console.log('es el click sobre el mismo valor. no hago nada');
            return;
        }

        meterValor('canal_aviso', eid_d_canal_aviso, canal_aviso_val);
        pintDivSelected('d_canal_aviso', eid_d_canal_aviso, canal_aviso_val);

        canal_aviso_anterior_val = canal_aviso_val;
    }
    //al cargar el formulario
    pintDivSelected('d_canal_aviso', eid_d_canal_aviso, canal_aviso_val);


    //estado_pedido
    select_estado_pedido.value = estado_pedido_val;//al cargar el formulario
    select_estado_pedido.onchange = async (e) => {
        pintContenedorEstado(eid_wr_estado_pedido, select_estado_pedido.value);

        const estado_pedido_val = e.target.value;

        if(estado_pedido_val === 'entregado'){
            //pongo que la taquilla está libre. los cambios se hacen al guardar
            input_id_taquilla.value = '';//reset
            eid_contenedor_taquillas_asignar.classList.add('d-none');
            
            eid_contenedor_una_taquilla_asignada.innerHTML = '';//reset

            const d_prim = document.createElement('div');
            d_prim.className = 'prim';
            d_prim.textContent = '(no asignada)';
            eid_contenedor_una_taquilla_asignada.append(d_prim);

            if(pedido.total_pagado == 0){
                buildModalPago(pedido_action);//aki solo añadir pago nuevo
            }
        }
    }


    let tipo_pago_anterior_val = tipo_pago_val;//por defecto

    //tipo_pago
    eid_d_tipo_pago.onclick = (e) => {
        //console.log('e.currentTarget: ', e.currentTarget);
        //console.log('e.target: ', e.target);

        const contenedor_dbtns = e.currentTarget;
        const btn = e.target;

        if(contenedor_dbtns.classList.contains('solo_ver')){
            return;//no dejo cambiar el valor si es form_ver
        }

        const tipo_pago_val = btn.dataset.value;

        if(tipo_pago_val == tipo_pago_anterior_val){
            console.log('es el click sobre el mismo valor. no hago nada');
            return;
        }

        meterValor('tipo_pago', eid_d_tipo_pago, tipo_pago_val);
        pintDivSelected('d_tipo_pago', eid_d_tipo_pago, tipo_pago_val);

        tipo_pago_anterior_val = tipo_pago_val;
    }
    //al cargar el formulario
    pintDivSelected('d_tipo_pago', eid_d_tipo_pago, tipo_pago_val);


    //estado_pago
    input_estado_pago.value = estado_pago_val || 'pendiente';//al cargar el formulario
    if(pedido_action == 'nuevo'){
        pintContenedorEstado(eid_wr_estado_pago, 'pendiente');
        checkEstadoPago('pendiente');        
    }else{
        pintContenedorEstado(eid_wr_estado_pago, estado_pago_val);
        checkEstadoPago(estado_pago_val);
    }


    //añado action onclick a wr_img_editar_en_ver
    const element_wr_img_editar_en_ver = form_pedido.querySelector('.wr_img_editar_en_ver');
    if(element_wr_img_editar_en_ver){
        element_wr_img_editar_en_ver.onclick = () => {
            openModal('full','Editar Pedido actual',null,'buildPedido',true,'editar');
        }
    }

    //btn Guardar
    const btn_GuardarForm = form_pedido.querySelector('#btn_GuardarForm');
    if(btn_GuardarForm){
        btn_GuardarForm.onclick = (e) => {
            guardarPedido(e, pedido_action);
        }
    }

    //Reasigno el contenedor
    if(['ver_sm','eliminar'].includes(pedido_action)){ 
        contenedor = contenedor_pedido_sm;        
    }else{
        contenedor = form_pedido;
        if(pedido_action == 'ver'){
            makeInputsDisabled(contenedor, true);//deshabilito los inputs
        }
    }

    eid_bl_modalFullInner.append(contenedor);

    //después de añadir al DOM ejecuto:
    calcularTotal();

    console.log('fin func');
}

function hideShowElementos(arr_elementos, valor){
    const input_total_pagado = document.querySelector('#form_pedido #total_pagado');

    if(valor == ''){
        //oculto total_pagado
        displayElementos(arr_elementos, false);

        if(input_total_pagado) {
            input_total_pagado.value = '';//reset ya que importe no esta pagado
            pedido.total_pagado = 0;
        }
    }else{
        //muestro total_pagado
        displayElementos(arr_elementos, true);
        
        if(input_total_pagado) {
            input_total_pagado?.focus();
            input_total_pagado.classList.add('blink_bg');
        }
    }

    calcularTotal();
}

function checkEstadoPago(valor){
    console.log('=== function checkEstadoPago() ===');
    
    const input_total_pagado = document.querySelector('#form_pedido #total_pagado');

    if(input_total_pagado){
        if(valor === 'pendiente'){
            input_total_pagado.value = '';//reset ya que importe no esta pagado
            pedido.total_pagado = 0;
        }

        if(valor === 'parcial'){
            // no reseteo el valor ya que el importe puede estár editandose. solo focus() 
            input_total_pagado.focus();
        }
    
        if(valor === 'pagado'){
            //el usuario debe introducir el importe MANUALMENTE SIEMPRE!
            input_total_pagado.focus();
        }

        calcularTotal();
    }
}

function addDivsInvisible(contenedor, selectorElement) {
    contenedor.querySelectorAll(selectorElement).forEach( (elemento,i) => {

        //añado div invisible despues de indices
        const n_taquilla = i + 1;

        if(arr_numeros_taquillas.includes(n_taquilla)){

            const div_invisible = document.createElement('div');
            div_invisible.className = 'invisible';

            elemento.after(div_invisible);
        }
    });
}

function crearTaquillaAsignada(id_taquilla, t_nombre, estado_taquilla, codigo_apertura){
    console.log('=== function crearTaquillaAsignada() ===');
    

    const taq = document.createElement('div');
    taq.className = `kvadrat ${estado_taquilla}`;
    taq.dataset.id_taquilla = id_taquilla;
    taq.innerHTML = `
        <div class="wr_close_taq">
            <span class="close">✕</span>
        </div>
        <div class="d_taq">
            <div class="taq_nombre">${t_nombre}</div>
            <div class="taq_codigo_apertura ${codigo_apertura ? '' : 'd-none'}">${codigo_apertura}</div>
        </div>
    `;
    taq.onclick= (e) => {
        console.log('taq.onclick');

        if(e.target.closest('.wr_close_taq')){//click sobre 'X' de cerrar taquilla
            
            const input_id_taquilla = document.querySelector('#form_pedido #id_taquilla');
            const eid_contenedor_una_taquilla_asignada = document.querySelector('#form_pedido #contenedor_una_taquilla_asignada');
            const eid_dbtn_asignar_taquilla = document.querySelector('#form_pedido #dbtn_asignar_taquilla');
            const eid_contenedor_taquillas_asignar = document.querySelector('#form_pedido #contenedor_taquillas_asignar');       

            if(input_id_taquilla) {
                input_id_taquilla.value = '';
            }

            taq.remove();

            if(eid_contenedor_una_taquilla_asignada){
                const d_prim = document.createElement('div');
                d_prim.className = 'prim';
                d_prim.textContent = '(no asignada)';
    
                eid_contenedor_una_taquilla_asignada.append(d_prim);
            }
            
            if(eid_contenedor_taquillas_asignar && eid_dbtn_asignar_taquilla){
                ocultarContenedor(eid_contenedor_taquillas_asignar.id, eid_dbtn_asignar_taquilla.id, tipo_display = 'flex');
            }
            
        }else{//ir a la taquilla

            verTaquilla(id_taquilla);

        }
    }

    return taq;
}

function crearDivItem(obj){
    console.log('=== function crearDivItem() ===');
    
    let cantidad_html = '';
    const tot_cantidad_metros_val = Number(obj.calc_cantidad_metros) + Number(obj.calc_cantidad_metros_bonificada);

    if (obj.tipo_item === 'producto') {
        cantidad_html = `<span>${obj.cantidad} m</span>`;
    } else {//bono, servicio
        cantidad_html = (Number(obj.cantidad) === 1) 
            ? `<span>${obj.cantidad} ud.</span>` 
            : `<span>${obj.cantidad} uds.</span>`;
    }

    if(obj.tipo_item === 'bono'){
        cantidad_html += ` <span class="separador_barra">|</span> <span>${tot_cantidad_metros_val} m</span>`;
    }

    const div_item = document.createElement('div');
    div_item.className = `div_item`;
    div_item.dataset.tipo_item = obj.tipo_item;
    div_item.dataset.id_item = obj.id;
    div_item.dataset.nombre = obj.nombre;
    div_item.dataset.precio = obj.precio;
    div_item.dataset.cantidad = obj.cantidad;
    div_item.dataset.cantidad_min = obj.cantidad_min;
    div_item.innerHTML = `
        <div class="d_art_row">
            <div class="datos_item datos_art">
                <div class="wr_id_nombre">
                    <div class="da_nombre">${obj.nombre}</div>
                </div>
            </div>

            <div class="wr_datos">
                <div class="art_cols art_col2 wr_cantidad_item">
                    <div class="cantidad_valor">${cantidad_html}</div>
                </div>

                <div class="wr_precios_importes">
                    <div class="art_cols art_col3 wr_precio_item">
                        <div class="precio_valor">${formatoImporte(obj.precio)} €</div>
                    </div>
                    <div class="art_cols art_col4 wr_importe_item">
                        <div class="importe_valor">${formatoImporte(obj.importe)} €</div>
                    </div>
                </div>
            </div>
        
            <div class="wr_close_item">
                <span class="close">✕</span>
            </div>
        </div>
    `;

    div_item.onclick= (e) => {
        console.log('div_item.onclick');

        //si el contenedor es de solo ver, no permito el click. 
        if(div_item.closest('#wr_items_pedido.solo_ver')){
            return;
        }
        
        // Eliminar artículo del pedido
        // Click en X para eliminar el div_item del pedido
        if(e.target.closest('.wr_close_item')){//click sobre 'X' de cerrar div_item
            const id_item = div_item.dataset.id_item;
            const tipo_item = div_item.dataset.tipo_item;

            pedido.arr_items = pedido.arr_items.filter(
                item =>
                    String(item.id) !== String(id_item) ||
                    item.tipo_item !== tipo_item
            );

            div_item.remove();
            calcularTotal();

            // Mostrar mensaje si la lista queda vacía
            if (pedido.arr_items.length === 0) {
                const d_prim = document.createElement('div');
                d_prim.className = 'prim';
                d_prim.textContent = 'Lista de elementos de pedido vacía.';

                contenedor_lista_items.append(d_prim);
            }

            return;
        }

        // Abrir o cerrar el menú para modificar cantidad
        // Click en la cantidad de metros SOLO en producto
        if (e.target.closest('.wr_cantidad_item')) {

            // Menú que ya está abierto en este artículo
            const menu_actual = div_item.querySelector('.wr_btns_menos_mas');

            // Si ya existe, lo cierro
            if (menu_actual) {
                menu_actual.remove();
                return;
            }

            // Cerrar otros menús abiertos
            removeElementosAll('.wr_btns_menos_mas');

            let cl_row_sm = (div_item.dataset.tipo_item === 'producto') ? 'd-flex' : 'd-none';

            // Creo el menú de manejar cantidad
            const wr_btns_menos_mas = document.createElement('div');
            wr_btns_menos_mas.className = 'wr_btns_menos_mas';
            wr_btns_menos_mas.innerHTML = `
                <div class="row row_big ${cl_row_sm}">
                    <div class="dbtn" data-action="valor_menos10">10 -</div>
                    <div class="dbtn" data-action="valor_mas10">10 +</div>
                </div>
                <div class="row row_big">
                    <div class="dbtn" data-action="valor_menos">1 -</div>
                    <div class="dbtn" data-action="valor_mas">1 +</div>
                </div>

                <div class="row row_sm ${cl_row_sm}">
                    <div class="dbtn" data-action="valor_mitad_menos">0.5 -</div>
                    <div class="dbtn" data-action="valor_mitad_mas">0.5 +</div>
                </div>
                <div class="row row_sm ${cl_row_sm}">
                    <div class="dbtn" data-action="decivalor_menos">0.1 -</div>
                    <div class="dbtn" data-action="decivalor_mas">0.1 +</div>
                </div>
            `;

            // 2. El menú gestiona sus propios botones
            // Click en un botón del menú de cantidad -/+
            wr_btns_menos_mas.onclick = (e) => {

                const btn = e.target.closest('[data-action]');

                if (!btn) return;

                switch (btn.dataset.action) {

                    case 'valor_menos10':
                        cambiarValor(div_item, -10);
                        break;

                    case 'valor_mas10':
                        cambiarValor(div_item, 10);
                        break;

                    case 'valor_menos':
                        cambiarValor(div_item, -1);
                        break;

                    case 'valor_mas':
                        cambiarValor(div_item, 1);
                        break;

                    case 'valor_mitad_menos':
                        cambiarValor(div_item, -0.5);
                        break;

                    case 'valor_mitad_mas':
                        cambiarValor(div_item, 0.5);
                        break;

                    case 'decivalor_menos':
                        cambiarValor(div_item, -0.1);
                        break;

                    case 'decivalor_mas':
                        cambiarValor(div_item, 0.1);
                        break;
                }

            };

            div_item.append(wr_btns_menos_mas);

        }
        
    }

    return div_item;
}

function removeElementosAll(selectorElement) {//quita/elimina todos los elementos del DOM con selectorElement
    document.querySelectorAll(`${selectorElement}`).forEach(element => {
        element?.remove();
    });
}

function cambiarValor(contenedor, incremento) {
    console.log('=== function cambiarValor() ===');

    const tipo_item = contenedor.dataset.tipo_item;
    const id_item = contenedor.dataset.id_item;
    

    // Buscar el artículo en el array único
    const item = pedido.arr_items.find(
        item =>
            String(item.id) === String(id_item) &&
            item.tipo_item === tipo_item
    );

    if (!item) return;

    // Obtener cantidad minima del item (0.5 o 1)
    const cantidad_min_item = Number(contenedor.dataset.cantidad_min) || 1;

    // Obtener cantidad actual (metros o unidades)
    let cantidad_item = parseFloat(item.cantidad) || cantidad_min_item;
    let cantidad_metros_item = parseFloat(item.cantidad_metros);
    let cantidad_metros_bonificada_item = parseFloat(item.cantidad_metros_bonificada);

    cantidad_item = Math.round((cantidad_item + incremento) * 10) / 10;//incremento
    
    const calc_cantidad_metros_item = Math.round((cantidad_metros_item * cantidad_item) * 10) / 10;//multiplico
    const calc_cantidad_metros_bonificada_item = Math.round((cantidad_metros_bonificada_item * cantidad_item) * 10) / 10;//multiplico

    // No permitir valores inferiores a cantidad_min_item
    // cantidad_item = Math.max(1, cantidad_item);//antes
    cantidad_item = Math.max(cantidad_min_item, cantidad_item);

    // Actualizar cantidad en item
    item.cantidad = cantidad_item;
    item.calc_cantidad_metros = calc_cantidad_metros_item;
    item.calc_cantidad_metros_bonificada = calc_cantidad_metros_bonificada_item;

    const hay_precios_fijos = (objCliente?.arr_precios_fijos?.length) ? true : false ;

    //si es producto, saco su precio de tarifas según cantidad de metros                    
    if(item.tipo_item === 'producto' && !hay_precios_fijos){
        // Actualizar precio según la tarifa de los metros actuales
        actualizarPrecioProductoSegunTarifa(item, contenedor);
    }

    const precio_item = Number(item.precio);

    // Actualizar artículo, importe y subtotal
    calcularImporteItem(
        contenedor, 
        cantidad_item, 
        cantidad_min_item, 
        cantidad_metros_item, 
        cantidad_metros_bonificada_item, 
        precio_item
    );

    calcularTotal();
}

function calcularImporteItem(
    contenedor, 
    cantidad, 
    cantidad_min, 
    cantidad_metros, 
    cantidad_metros_bonificada, 
    precio
) {
    console.log('=== function calcularImporteItem() ===');

    const cantidad_min_val = parseFloat(cantidad_min);
    const cantidad_val = parseFloat(cantidad) || cantidad_min_val;
    let precio_val = parseFloat(precio);
    let importe_val = cantidad_val * precio_val;
    
    const cantidad_metros_val = parseFloat(cantidad_metros);
    const cantidad_metros_bonificada_val = parseFloat(cantidad_metros_bonificada);
    const calc_cantidad_metros_val = cantidad_val * parseFloat(cantidad_metros);
    const calc_cantidad_metros_bonificada_val = cantidad_val * parseFloat(cantidad_metros_bonificada);
    const tot_cantidad_metros_val = calc_cantidad_metros_val + calc_cantidad_metros_bonificada_val;

    console.log('calc_cantidad_metros_val:', calc_cantidad_metros_val);
    console.log('calc_cantidad_metros_bonificada_val:', calc_cantidad_metros_bonificada_val);

    // Actualizar objeto pedido
    const id_item = contenedor.dataset.id_item;
    const tipo_item_item = contenedor.dataset.tipo_item;

    const item_pedido = pedido.arr_items.find(
        item =>
            String(item.id) === String(id_item) &&
            item.tipo_item === tipo_item_item
    );

    //reviso si el el producto es el mismo tipo que bono
    if(Object.keys(objCliente).length > 0){
        console.log('--- hay objCliente y no es vacio ---');
        
        const item_sm = objCliente.arr_saldo_metros.find(v => v.id_producto == id_item);
        
        if(item_sm){
            console.log('--- hay obj_aaa ---');

            if(tot_cantidad_metros_val < item_sm.saldo_metros){
                console.warn('reseteo precio----');
                importe_val = 0;
            }else{

                //actualizo el precio segun cantidad de metros calculables (total_saldo - cantidad_val)
                const cantidad_calc = cantidad_val - item_sm.saldo_metros;
                console.log('cantidad_calc: ', cantidad_calc);
                
                actualizarPrecioProductoSegunTarifaConCantidadCalculable(item_pedido, cantidad_calc);
                console.log('item_pedido.precio: ', item_pedido.precio);

                precio_val = Number(item_pedido.precio);

                console.warn('resto cantidad y sigo con el precio----');
                importe_val = (cantidad_val - item_sm.saldo_metros) * precio_val;
            }
        }
    }

    if (item_pedido) {
        item_pedido.cantidad = cantidad_val;
        item_pedido.cantidad_metros = cantidad_metros_val;
        item_pedido.cantidad_metros_bonificada = cantidad_metros_bonificada_val;
        item_pedido.calc_cantidad_metros = calc_cantidad_metros_val;
        item_pedido.calc_cantidad_metros_bonificada = calc_cantidad_metros_bonificada_val;
        item_pedido.tot_cantidad_metros = tot_cantidad_metros_val;
        item_pedido.precio = precio_val;
        item_pedido.importe = importe_val;
    }

    let cantidad_html = '';
    
    if (contenedor.dataset.tipo_item === 'producto') {
        cantidad_html = `<span>${cantidad_val} m</span>`;
    } else {//bono, servicio
        cantidad_html = (Number(cantidad_val) === 1) 
            ? `<span>${cantidad_val} ud.</span>` 
            : `<span>${cantidad_val} uds.</span>`;
    }

    if(contenedor.dataset.tipo_item === 'bono'){
        cantidad_html += ` <span class="separador_barra">|</span> <span>${tot_cantidad_metros_val} m</span>`;
    }

    
    // Actualizar DOM
    const elemento_cantidad = contenedor.querySelector('.cantidad_valor');
    if (elemento_cantidad) {
        elemento_cantidad.innerHTML = cantidad_html;
    }

    const elemento_precio = contenedor.querySelector('.precio_valor');
    if (elemento_precio) {
        elemento_precio.textContent = `${formatoImporte(precio_val)} €`;
    }

    const elemento_importe = contenedor.querySelector('.importe_valor');
    if (elemento_importe) {
        elemento_importe.textContent = `${formatoImporte(importe_val)} €`;
    }

    return importe_val;
}

function calcularTotal() {
    console.log('=== function calcularTotal() ===');

    // Sumar los subtotales de productos y servicios
    const subtotal_items = pedido.arr_items.reduce(
        (total, item) => total + (parseFloat(item.importe) || 0),
        0
    );
    
    //calculo totales de metros
    const metros_producto_items = pedido.arr_items
    .filter(v => v.tipo_item === 'producto') //filtro solo productos
    .reduce(
        (total, item) => total + (parseFloat(item.cantidad) || 0),
        0
    );

    const metros_bono_items = pedido.arr_items
    .filter(v => v.tipo_item === 'bono') //filtro solo bono
    .reduce(
        (total, item) => total + (parseFloat(item.calc_cantidad_metros) || 0),
        0
    );

    const metros_bono_bonificados_items = pedido.arr_items
    .filter(v => v.tipo_item === 'bono') //filtro solo productos
    .reduce(
        (total, item) => total + (parseFloat(item.calc_cantidad_metros_bonificada) || 0),
        0
    );

    pedido.metros_producto = Math.round(metros_producto_items * 100) / 100;
    pedido.metros_bono = Math.round(metros_bono_items * 100) / 100;
    pedido.metros_bono_bonificados = Math.round(metros_bono_bonificados_items * 100) / 100;
    pedido.total_metros = Math.round((pedido.metros_producto + pedido.metros_bono + pedido.metros_bono_bonificados) * 100) / 100;
    
    pedido.total_metros_bono = Math.round((pedido.metros_bono + pedido.metros_bono_bonificados) * 100) / 100;

    // Subtotal general
    pedido.subtotal = Math.round(
        // (subtotal_productos + subtotal_bonos + subtotal_servicios) * 100
        subtotal_items * 100
    ) / 100;

    //si hay que contar con iva
    if(pedido.iva_incluido){
        
        // Calcular IVA (21 %)
        pedido.iva_total = Math.round(
            pedido.subtotal * 0.21 * 100
        ) / 100;

        // Total con IVA
        pedido.total = Math.round(
            (pedido.subtotal + pedido.iva_total) * 100
        ) / 100;
    
    }else{
        pedido.iva_total = 0;
        pedido.total = pedido.subtotal;
    }

    //calculo informe de pago
    pedido.saldo = Math.round((pedido.total_pagado - pedido.total) * 100) / 100;
    pedido.saldo_metros = Math.round((pedido.total_metros_bono - pedido.total_metros) * 100) / 100;

    let cl_saldo = 'color_def';//gris
    let text_informe_info = (pedido.total > 0) 
        ? 'Saldo <b>0.00</b> € significa que todo está pagado correctamente y no hay ningún importe pendiente del pedido.'
        : 'Saldo <b>0.00</b> € significa que todavía no hay ningún importe pendiente del pedido.';//def

    if(pedido.saldo > 0){
        cl_saldo = 'color_green';
        text_informe_info = `Saldo positivo <b>${formatoImporte(pedido.saldo)} €</b> significa que el pedido se ha pagado de más y hay un crédito a favor.`;
    }else if(pedido.saldo < 0){
        cl_saldo = 'color_red';
        text_informe_info = `Saldo negativo <b>${formatoImporte(pedido.saldo)} €</b> significa que el pedido tiene un importe pendiente de pago.`;
    }

    pedido.info_saldo_pedido = text_informe_info;

    //=================================================================================================
    // Actualizar DOM
    //=================================================================================================
    //divs de totales de metros
    const d_metros_producto = document.querySelector('#contenedor_totales_metros .d_metros_producto');
    const d_metros_bono = document.querySelector('#contenedor_totales_metros .d_metros_bono');
    const d_metros_bono_bonificados = document.querySelector('#contenedor_totales_metros .d_metros_bono_bonificados');
    
    //totales de metros
    const sp_metros_producto = document.querySelector('#contenedor_totales_metros .sp_metros_producto');
    const sp_metros_bono = document.querySelector('#contenedor_totales_metros .sp_metros_bono');
    const sp_metros_bono_bonificados = document.querySelector('#contenedor_totales_metros .sp_metros_bono_bonificados');
    const sp_total_metros = document.querySelector('#contenedor_totales_metros .sp_total_metros');

    //totales de precio e importe
    const sp_subtotal = document.querySelector('#contenedor_totales .sp_subtotal');
    const sp_iva_total = document.querySelector('#contenedor_totales .sp_iva_total');
    const sp_total = document.querySelector('#contenedor_totales .sp_total');
    
    //informe pago
    const sp_importe_total = document.querySelector('#contenedor_pago .sp_importe_total');
    const sp_total_pagado = document.querySelector('#contenedor_pago .sp_total_pagado');
    const sp_saldo = document.querySelector('#contenedor_pago .sp_saldo');
    const d_saldo = document.querySelector('#contenedor_pago .d_saldo');

    //inputs ocultos
    const input_metros_producto = document.querySelector('#metros_producto');
    const input_metros_bono = document.querySelector('#metros_bono');
    const input_metros_bono_bonificados = document.querySelector('#metros_bono_bonificados');
    const input_total_metros = document.querySelector('#total_metros');
    const input_subtotal = document.querySelector('#subtotal');
    const input_iva_total = document.querySelector('#iva_total');
    const input_total = document.querySelector('#total');
    
    //estado_pago
    const eid_wr_estado_pago = document.querySelector('#form_pedido #wr_estado_pago');
    const input_estado_pago = document.querySelector('#form_pedido #estado_pago');
    const eid_estado_pago_text = document.querySelector('#form_pedido #estado_pago_text');

    d_metros_producto?.classList.toggle('d-none', (pedido.metros_producto == 0));//si es 0 -> lo oculta, si es mas de 0 -> lo muestra
    d_metros_bono?.classList.toggle('d-none', (pedido.metros_bono == 0));//si es 0 -> lo oculta, si es mas de 0 -> lo muestra
    d_metros_bono_bonificados?.classList.toggle('d-none', (pedido.metros_bono_bonificados == 0));//si es 0 -> lo oculta, si es mas de 0 -> lo muestra
    
    //sp_metros_producto
    if (sp_metros_producto) {
        sp_metros_producto.textContent = `${formatoMetros(pedido.metros_producto)} m`;
    }
    if (input_metros_producto) {
        input_metros_producto.value = pedido.metros_producto.toFixed(1);
    }
    
    //sp_metros_producto
    if (sp_metros_bono) {
        sp_metros_bono.textContent = `${formatoMetros(pedido.metros_bono)} m`;
    }
    if (input_metros_bono) {
        input_metros_bono.value = pedido.metros_bono.toFixed(1);
    }
    
    //sp_metros_producto
    if (sp_metros_bono_bonificados) {
        sp_metros_bono_bonificados.textContent = `${formatoMetros(pedido.metros_bono_bonificados)} m`;
    }
    if (input_metros_bono_bonificados) {
        input_metros_bono_bonificados.value = pedido.metros_bono_bonificados.toFixed(1);
    }
    
    //sp_metros_producto
    if (sp_total_metros) {
        sp_total_metros.textContent = `${formatoMetros(pedido.total_metros)} m`;
    }
    if (input_total_metros) {
        input_total_metros.value = pedido.total_metros.toFixed(1);
    }
 
 
    //subtotal
    if (sp_subtotal) {
        sp_subtotal.textContent = `${formatoImporte(pedido.subtotal)} €`;
    }
    if (input_subtotal) {
        input_subtotal.value = pedido.subtotal.toFixed(2);
    }

    //iva_total
    if (sp_iva_total) {
        sp_iva_total.textContent = `${formatoImporte(pedido.iva_total)} €`;
    }
    if (input_iva_total) {
        input_iva_total.value = pedido.iva_total.toFixed(2);
    }

    //total
    if (sp_total) {
        sp_total.textContent = `${formatoImporte(pedido.total)} €`;
    }
    if (input_total) {
        input_total.value = pedido.total.toFixed(2);
    }


    //informe pago - total
    if (sp_importe_total) {
        sp_importe_total.textContent = `${formatoImporte(pedido.total)} €`;
    }
    //informe pago - total_pagado
    if (sp_total_pagado) {
        sp_total_pagado.textContent = `${formatoImporte(pedido.total_pagado)} €`;
    }
    //informe pago - saldo
    if (sp_saldo) {
        sp_saldo.textContent = `${formatoImporte(pedido.saldo)} €`;
    }
    if(d_saldo){
        d_saldo.classList.remove('color_green', 'color_red');
        d_saldo.classList.add(cl_saldo);
    }

    if(eid_wr_estado_pago && eid_estado_pago_text && input_estado_pago){
        if(pedido.total > 0 && pedido.total_pagado >= pedido.total){
            input_estado_pago.value = 'pagado';
            eid_estado_pago_text.textContent = (pedido.total_pagado == pedido.total) ? 'Pagado' : 'Pagado +';
        }else{
            if(pedido.total_pagado > 0 && pedido.total_pagado < pedido.total){
                input_estado_pago.value = 'parcial';
                eid_estado_pago_text.textContent = 'Parcial';
            }else{
                input_estado_pago.value = 'pendiente';
                eid_estado_pago_text.textContent = 'Pendiente';
            }
        }
        pintContenedorEstado(eid_wr_estado_pago, input_estado_pago.value);
    }

    calcularSaldoCliente();
    //calcularSaldoMetrosCliente();

    return pedido;
}

function calcularSaldoCliente() {
    console.log('=== function calcularSaldoCliente() ===');

    const saldo_old = (Math.round(objCliente.saldo * 100) / 100) || 0;
    const saldo_pedido = pedido.saldo;
    const saldo_new = Math.round((saldo_old + pedido.saldo) * 100) / 100;

    let cl_saldo_new = 'color_def';//gris
    let text_informe_info = 'Saldo <b>0.00</b> € significa que el cliente ha pagado todo correctamente y no hay ningún importe pendiente por su parte.';//def

    if(saldo_new > 0){
        cl_saldo_new = 'color_green';
        text_informe_info = `Saldo positivo <b>${formatoImporte(saldo_new)}</b> € significa que el cliente ha pagado de más y tiene un crédito a su favor.`;
    }else if(saldo_new < 0){
        cl_saldo_new = 'color_red';
        text_informe_info = `Saldo negativo <b>${formatoImporte(saldo_new)}</b> € significa que el cliente tiene un importe pendiente de pago.`;
    }

    cliente.info_saldo_cliente = text_informe_info;

    // Actualizar DOM
    const sp_saldo_actual = document.querySelector('#contenedor_saldo_cliente .sp_saldo_actual');
    const sp_saldo_pedido = document.querySelector('#contenedor_saldo_cliente .sp_saldo_pedido');
    const sp_saldo_new = document.querySelector('#contenedor_saldo_cliente .sp_saldo_new');
    const d_saldo_new = document.querySelector('#contenedor_saldo_cliente .d_saldo_new');

    //saldo_old
    if (sp_saldo_actual) {
        sp_saldo_actual.textContent = `${formatoImporte(saldo_old)} €`;
    }
    //saldo_pedido
    if (sp_saldo_pedido) {
        sp_saldo_pedido.textContent = `${formatoImporte(saldo_pedido)} €`;
    }
    //saldo_new
    if (sp_saldo_new) {
        sp_saldo_new.textContent = `${formatoImporte(saldo_new)} €`;
    }
    if(d_saldo_new){
        d_saldo_new.classList.remove('color_green', 'color_red');
        d_saldo_new.classList.add(cl_saldo_new);
    }

    return saldo_new;
}

function calcularSaldoMetrosCliente() {
    console.log('=== function calcularSaldoMetrosCliente() ===');

    const saldo_metros_old = (Math.round(objCliente.saldo_metros * 100) / 100) || 0;
    const saldo_metros_pedido = pedido.saldo_metros;
    const saldo_metros_new = Math.round((saldo_metros_old + pedido.saldo_metros) * 100) / 100;

    let cl_saldo_metros_new = 'color_def';//gris
    let text_informe_info = 'Saldo <b>0</b> m significa que el cliente no tiene ningúun metro disponible.';//def

    if(saldo_metros_new > 0){
        cl_saldo_metros_new = 'color_green';
        text_informe_info = `Saldo positivo <b>${formatoMetros(saldo_metros_new)}</b> m significa que el cliente tiene metros disponibles.`;
    }else if(saldo_metros_new < 0){
        cl_saldo_metros_new = 'color_red';
        text_informe_info = `Saldo negativo <b>${formatoMetros(saldo_metros_new)}</b> m significa que el cliente no tiene metros disponibles.`;
    }

    cliente.info_saldo_metros_cliente = text_informe_info;

    // Actualizar DOM
    const sp_saldo_metros_actual = document.querySelector('#contenedor_saldo_metros_cliente .sp_saldo_metros_actual');
    const sp_saldo_metros_pedido = document.querySelector('#contenedor_saldo_metros_cliente .sp_saldo_metros_pedido');
    const sp_saldo_metros_new = document.querySelector('#contenedor_saldo_metros_cliente .sp_saldo_metros_new');
    const d_saldo_metros_new = document.querySelector('#contenedor_saldo_metros_cliente .d_saldo_metros_new');

    //saldo_old
    if (sp_saldo_metros_actual) {
        sp_saldo_metros_actual.textContent = `${formatoMetros(saldo_metros_old)} m`;
    }
    //saldo_pedido
    if (sp_saldo_metros_pedido) {
        sp_saldo_metros_pedido.textContent = `${formatoMetros(saldo_metros_pedido)} m`;
    }
    //saldo_new
    if (sp_saldo_metros_new) {
        sp_saldo_metros_new.textContent = `${formatoMetros(saldo_metros_new)} m`;
    }
    if(d_saldo_metros_new){
        d_saldo_metros_new.classList.remove('color_green', 'color_red');
        d_saldo_metros_new.classList.add(cl_saldo_metros_new);
    }

    return saldo_metros_new;
}

function clearImportePagado(){
    console.log('=== function clearImportePagado() ===');

    const input_total_pagado = document.querySelector('#form_pedido #total_pagado');
    if(input_total_pagado){
        input_total_pagado.classList.remove('blink_bg');
    }

    pedido.total_pagado = 0;
    calcularTotal();
}

function pintDivSelected(id_div, contenedor, valor, class_element = 'dbtn'){
    console.log('=== function pintDivSelected() ===');

    if(!arr_divs_permitidos.includes(id_div) || !contenedor || [null, undefined, ''].includes(valor)){
        return;
    }

    const elementosAll = contenedor.querySelectorAll(`.${class_element}`);
    let elemento_to_scroll;

    elementosAll.forEach(elemento => {
        if(elemento.dataset.value == valor){
            elemento.classList.add('active');
            elemento_to_scroll = elemento;
        } else {
            elemento.classList.remove('active');
        }
    });

    //scroll al elemento activo sin mover al top, solo horizontalmente
    elemento_to_scroll?.scrollIntoView({
        behavior: "smooth",
        block: "nearest",//horizontalmente
        inline: "center" //start, end
    });

    // contenedor.scrollTo({
    //     left: elemento_to_scroll.offsetLeft - contenedor.offsetLeft,
    //     behavior: "smooth"
    // });

}

function meterValor(nombre_valor, contenedor, valor){//nombre_valor: 'canal_venta','canal_aviso', 'tipo_pago'
    console.log('=== function meterValor() ===');

    console.log('nombre_valor: ', nombre_valor);
    console.log('contenedor: ', contenedor);
    console.log('valor: ', valor);    

    if(!arr_valores_permitidos.includes(nombre_valor) || !contenedor || [null, undefined, ''].includes(valor)){
        return;
    }

    const dbtnAll = contenedor.querySelectorAll('.dbtn');
    dbtnAll.forEach(dbtn => {
        if(dbtn.dataset.value == valor){
            dbtn.classList.add('active');
        } else {
            dbtn.classList.remove('active');
        }
    });

    if(contenedor.id === `d_${nombre_valor}`){//'d_canal_venta','d_canal_aviso','d_tipo_pago'
        const input_canal = document.querySelector(`#${nombre_valor}`);
        if(input_canal){
            input_canal.value = valor;
        }
    }    
    
    //iva_incluido
    if(contenedor.id === `d_iva_incluido`){
        const d_subtotal = document.querySelector(`#contenedor_totales .d_subtotal`);
        const d_iva_total = document.querySelector(`#contenedor_totales .d_iva_total`);

        if(d_subtotal && d_iva_total){
            if(valor == 1){
                pedido.iva_incluido = 1;
                d_subtotal.classList.toggle('d-none',false);
                d_iva_total.classList.toggle('d-none',false);
            }else{
                pedido.iva_incluido = 0;
                d_subtotal.classList.toggle('d-none',true);
                d_iva_total.classList.toggle('d-none',true);    
            }
        }
        calcularTotal();
    }    
}

async function guardarPedido(event, pedido_action){
    console.log('=== function guardarPedido() ===');
    
    if(event){
        console.log('hay event. no lo propago...')
        event.preventDefault();
    }

    try {
        
        // if(get_cookieConsent && get_cookieConsent === 'rejected'){
        //     let aviso_text = `<span>${obj_lang.d315}</span>`;//Si no aceptas cookies no puedes crear una cuenta.
        //     aviso_text += ` <a onclick="showBlockCookies(); closeModal(null,true);">${obj_lang.d316}</a>.`;//Seleccionar Coockies
        //     openModal('center','Cookies',aviso_text,'showAviso');
        //     return;
        // }      

        const form_pedido = document.getElementById('form_pedido');

        const id_almacen = form_pedido?.querySelector('#id_almacen').value.trim();
        const id_cliente = form_pedido?.querySelector('#id_cliente').value.trim();
        const id_taquilla = form_pedido?.querySelector('#id_taquilla').value.trim();
        const canal_venta = form_pedido?.querySelector('#canal_venta').value.trim();
        const canal_aviso = form_pedido?.querySelector('#canal_aviso').value.trim();
        const fecha_pedido = form_pedido?.querySelector('#fecha_pedido').value.trim();
        const titulo = form_pedido?.querySelector('#titulo').value.trim();
        const comentario = form_pedido?.querySelector('#comentario').value.trim();
        const estado_pedido = form_pedido?.querySelector('#estado_pedido').value.trim();
        const tipo_pago = form_pedido?.querySelector('#tipo_pago').value.trim();
        const estado_pago = form_pedido?.querySelector('#estado_pago').value.trim();
    
        let errors = [];

        if(id_cliente == ''){
            errors.push('Cliente');
        }
        if(fecha_pedido == ''){
            errors.push('Fecha');
        }
        if(canal_venta == ''){
            errors.push('Canal de venta');
        }
        if(estado_pago == ''){
            errors.push('Estado de pago');
        }
       
        if(errors.length > 0){
            
            let error_text = '';
            errors.forEach(error => {
                error_text += `<p> - ${error}</p>`;
            });
            
            let aviso_text = `<p>Por favor, rellena los siguientes datos: </p> ${error_text}`;
            
            showToast('error', aviso_text, 50, 'center', true, 'Error en los campos introducidos');
            return;
        }

        if(estado_pago == 'entregado' && pedido.total_pagado == 0){
            let aviso_text = `
                <p>Con el estado de pago <b>Entregado</b> el total pagado no puede ser 0. Introduce pagos correspondientes.</p>
                <p>Si no se ha pagado nada todavía, el  pedido seguirá con el estado de pago <b>Pendiente</b>.</p>
            `;
            showToast('error', aviso_text, 50, 'center', true, 'Atención');
            //return;
        }

        if(pedido_action == 'editar_estado'){
            
            objTaquilla = await getDataTaquillaFromBd(id_taquilla);
            console.log('objTaquilla: ', objTaquilla);

            const pregunta = `
                <h3>¿Estás seguro de que quieres guardar el pedido con los siguientes datos?</h3> 
                <p><span class="cl_campo mw_campo_100">id:</span> ${id_pedido}</p> 
                <p><span class="cl_campo mw_campo_100">Cliente:</span> ${escaparHTML(objCliente.nombre) || '(no asignado)'}</p> 
                <p><span class="cl_campo mw_campo_100">Taquilla:</span> ${escaparHTML(objTaquilla.nombre) || '(no asignado)'}</p> 
                <p><span class="cl_campo mw_campo_100">Estado de pedido:</span> ${escaparHTML(convertirToTitleCase(estado_pedido)) || '--'}</p> 
                <p><span class="cl_campo">Estado de pago:</span> ${escaparHTML(convertirToTitleCase(estado_pago)) || '--'}</p> 
            `;

            const respuesta = await openModal( //aqui await es importante!
                'center',
                'Guardar pedido',
                pregunta,
                'confirmGuardar',
                true,
                id_pedido
            );

            if(!respuesta){
                //console.log("7755. Cancelar..."); //clic en "Cancelar"
                return;
            }

            let text1 = 'sigo adelante para eliminar el pedido...'; //clic en "Aceptar"
            console.log(text1);
            //alert(text1);
        }

        //reviso si por lo menos un item tiene tipo_servicio 'envio'
        const hay_item_envio = pedido.arr_items.some(v => v.tipo_servicio === 'envio');
        const has_envio = (hay_item_envio) ? 1 : 0 ;

        const objPedidoToSend = {
            id_pedido: id_pedido || null, //ya que se añade un nuevo pedido, entonces no hay id_pedido
            id_almacen,
            id_cliente,
            id_taquilla,
            fecha_pedido,
            titulo,
            comentario,
            canal_venta,
            canal_aviso,
            tipo_pago,
            estado_pedido,
            estado_pago,

            // Datos métricos del pedido
            metros_producto: pedido.metros_producto,
            metros_bono: pedido.metros_bono,
            metros_bono_bonificados: pedido.metros_bono_bonificados,
            total_metros: pedido.total_metros,

            // Datos económicos del pedido
            subtotal: pedido.subtotal,
            iva_incluido: pedido.iva_incluido,
            iva_total: pedido.iva_total,
            total: pedido.total,
            total_pagado: pedido.total_pagado,

            has_envio: has_envio,

            // Líneas del pedido
            arr_items: pedido.arr_items,
            
            // Líneas de pagos del pedido
            arr_pagos: pedido.arr_pagos
        }
        console.log('objPedidoToSend: ',objPedidoToSend);
    
        const data = await insertarPedidoDatos(objPedidoToSend);
        console.log('data: ',data);
    
        if(data.success){                
            
            //Mensaje de guardar - OK
            if(data.mensaje){
                showToast('ok', data.mensaje, 5000);
            }

            if(data.id_pedido){
                console.log('id_pedido: ', data.id_pedido);
                id_pedido = data.id_pedido;//guardo el id del pedido recién creada

                //guardo el objeto antiguo para comparar después con el nuevo
                const objPedidoOld = structuredClone(objPedido);
                const objClienteOld = structuredClone(objCliente);//para actualizar saldo si se ha cambiado total_pagado

                //Cojo datos del pedido desde BD
                objPedido = await getDataPedidoFromBd(id_pedido);//IMPORTANTE para cojer todos los datos necesarios
                console.log('objPedido: ', objPedido);

                const itemPedidoUpdate = objDataPedidos?.arr_data?.find(item => item.id_pedido == id_pedido);
                if (itemPedidoUpdate) {//es update del pedido existente
    
                    Object.assign(itemPedidoUpdate, objPedido);
                    // el objeto dentro de arr_data ya está actualizado

                    //Actualizo d_art 
                    pintPedidoActiveSoloDatos();//en el contenedor_pedidos

                    //si se ha cambiado total_pagado, hago load de todos movimientos
                    if(Number(pedido?.total_pagado) != Number(objPedidoOld.total_pagado)){
                        //actualizo movimientos y obj y DOM
                        await loadClientesAll();//para actualizar su saldo
                        await loadMovimientosAll();//para actualizar movimientos
                    }

                } else {//es insert del pedido nuevo
    
                    console.log('No encontrado objPedido.id_pedido en objDataPedidos.arr_data');
                    //entonces es un pedido nuevo que se crea

                    //1.debo añadir objPedido en objDataPedidos.arr_data al inicio (si existe!)
                    objDataPedidos?.arr_data?.push(objPedido);//añado al final del array

                    //2.debo aumentar el numero de total pedidos (si existe!)
                    if (objDataPedidos?.totalRows != null){
                        objDataPedidos.totalRows++;
                    }

                    //3. old -> debo pintar d_pedido en el top del contenedor
                    //3. new -> pero en vez de uno pinto todos para actualizar div filtros aplicados
                    //pintPedidoOne(objPedido, 'arriba');//div de pedido se pinta al inicio (arriba)
                    await loadPedidosAll();

                    marcarPedidoComoActive();
                }

                //si se ha cambiado total_pagado, actualizo objCliente
                if(Number(objPedidoOld.total_pagado) !== Number(objPedido.total_pagado)){
                    const objClienteOld = structuredClone(objCliente);//para actualizar saldo si se ha cambiado total_pagado
                    
                    //Cojo datos del pedido desde BD
                    objCliente = await getDataClienteFromBd(objPedido.id_cliente);//IMPORTANTE para cojer todos los datos necesarios
                    console.log('objCliente: ', objCliente);

                    const itemClienteUpdate = objDataClientes?.arr_data?.find(item => item.id_cliente == objPedido.id_cliente);
                    if (itemClienteUpdate) {//es update del cliente existente
        
                        Object.assign(itemClienteUpdate, objCliente);
                        // el objeto dentro de arr_data ya está actualizado

                        //Actualizo d_art 
                        pintClienteActiveSoloDatos();//en el contenedor_clientes
                    }

                }

                //actualizo Taquillas y obj y DOM
                await loadTaquillasAll();

                closeModal(null,true);
            }
           
        }else{

            //Error al guardar  
            if(data.error){
                showToast('error', data.error, 1000, 'center', true, 'Error');
            }

        }
    
    } catch (error) {
        // Código a realizar cuando se rechaza la promesa
        console.error('guardarPedido(). error: ',error);
    }

}

async function insertarPedidoDatos(objPedido) {
    console.log('=== function insertarPedidoDatos(objPedido) ===');

    try {
        
        // if(get_cookieConsent && get_cookieConsent === 'rejected'){
        //     let aviso_text = `Si no aceptas cookies no puedes insertar datos. <a onclick="showBlockCookies(); closeModal(null,true);">Seleccionar Coockies</a>.`;
        //     openModal('center','Cookies',aviso_text,'showAviso');
        //     return;
        // }

        if(!objPedido || Object.keys(objPedido).length == 0){
            alert('No hay todos los parametros necesarios del pedido...');//'No hay todos los parametros necesarios.'
            return;
        }

        console.log('objPedido: ',objPedido);

        const objPedido_str = JSON.stringify(objPedido);
        console.log('objPedido_str: ',objPedido_str);

        const nombre_fichero = 'insertar_datos_pedido_one.php';

        const response = await fetch(`../app/php/datos/pedido/${nombre_fichero}`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: objPedido_str
        });

        const text = await response.text();

        if(!text.trim()) {
            throw new Error('Respuesta vacía del servidor');
        }
        console.log('text:', text);

        if(!response.ok){
            console.error('❌ HTTP ERROR', response.status);
            console.error(text.slice(0, 300));
            throw new Error(`HTTP (error ${nombre_fichero}) ${response.status}`);
        }

        try {
            
            const data = JSON.parse(text);
            console.log('data:', data);
            
            return data;    

        } catch (error) {
            
            console.error(`❌ JSON inválido en ${nombre_fichero}`);
            console.error(text.slice(0, 500));
            console.error('error.name: ', error.name);            
            console.error('error.message: ', error.message);            

            throw new Error(
                `JSON inválido en ${nombre_fichero}`,
                { cause: error }
            );
        }        

    } catch (error) {
        console.error('Error en la función insertarPedidoDatos: ', error);
    }
}

async function deletePedido(event){
    console.log('=== function deletePedido() ===');
    event.preventDefault();
    event.stopPropagation();

    try {
    
        id_pedido = objPedido.id_pedido;
        console.log('id_pedido: ', id_pedido);

        if(!id_pedido){
            alert('id_pedido no está indicado... hago return.');
        }

        const pregunta = `
            <h3>¿Estás seguro de que quieres ELIMINAR IRREVERSIBLEMENTE el pedido con los siguientes datos?</h3> 
            <p><span class="cl_campo">id:</span> ${id_pedido}</p> 
            <p><span class="cl_campo">Nombre:</span> ${escaparHTML(objPedido.nombre) || '(no asignado)'}</p> 
            <p><span class="cl_campo">Teléfono:</span> ${escaparHTML(objPedido.telefono) || '(no asignado)'}</p> 
            <p><span class="cl_campo">Comentario:</span> ${escaparHTML(objPedido.comentario) || '(sin comentario)'}</p> 
            <p><span class="cl_campo">Total:</span> ${escaparHTML(objPedido.total) || '--'} €</p> 
            <h3>¡Esta acción no se podrá deshacer!</h3>
        `;

        const respuesta = await openModal( //aqui await es importante!
            'center',
            'Eliminar pedido',
            pregunta,
            'confirmDelete',
            true,
            id_pedido
        );

        if(!respuesta){
            //console.log("7755. Cancelar..."); //clic en "Cancelar"
            return;
        }

        let text1 = 'sigo adelante para eliminar el pedido...'; //clic en "Aceptar"
        console.log(text1);

        const data = await deletePedidoFromBd();
        console.log('data: ',data);

        if(data.success){
            
            //Mensaje de eliminar - OK
            if(data.mensaje){
                showToast('ok', data.mensaje, 5000);
            }

            if(data.id_pedido){
                console.log('id_pedido: ', data.id_pedido);

                const totalAntes = objDataPedidos.arr_data.length;

                //elimino el objeto del pedido eliminado desde objeto de todos los pedidos encontrados usando filter
                objDataPedidos.arr_data = objDataPedidos.arr_data.filter(
                    item => item.id_pedido !== id_pedido
                );

                const totalDespues = objDataPedidos.arr_data.length;
                const pedido_is_deleted = totalDespues < totalAntes;

                if(pedido_is_deleted){
                    console.log('pedido eliminado de objDataPedidos');
                }else{
                    console.log('pedido NO eliminado de objDataPedidos');
                }

                //Elimino elemento d_pedido de los pedidos encontrados en 'contenedor_pedidos'
                eid_contenedor_pedidos.querySelector(`.d_pedido[data-id_pedido="${id_pedido}"]`).remove();
                eid_block_pedidos.scrollIntoView({behavior: 'smooth'});//hago scroll al top del formulario donde hay mensaje

                id_pedido = null;
                objPedido = {};//reseteo objeto pedido

                //al eliminar uno pinto todos los registros para actualizar div filtros aplicados
                await loadPedidosAll();

                //actualizo clientes para calcular su saldo 
                await loadClientesAll();
                
                //actualizo taquillas
                await loadTaquillasAll();
            }
            
        }else{
            
            //Error al eliminar  
            if(data.error){
                showToast('error', data.error, 1000, 'center', true, 'Error');
            }

        }

    } catch (error) {
        // Código a realizar cuando se rechaza la promesa
        console.error('deletePedido. error: ',error);        
    }

}

async function deletePedidoFromBd(){
    console.log('=== function deletePedidoFromBd() ===');

    try {
        
        if(!hay_id(id_pedido, 'id_pedido', 'deletePedidoFromBd()')){
            return; // <- se detiene aquí si no hay id_pedido
        }

        const nombre_fichero = 'eliminar_datos_pedido_one.php';
               
        const response = await fetch(`../app/php/datos/pedido/${nombre_fichero}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json', // Especificar el tipo de contenido como JSON
            },
            body: JSON.stringify({
                id_pedido: id_pedido
            }), // Convertir los datos a formato JSON
        });


        const text = await response.text();

        if(!text.trim()) {
            throw new Error('Respuesta vacía del servidor');
        }

        console.log('text:', text);

        if(!response.ok){
            console.error('❌ HTTP ERROR', response.status);
            console.error(text.slice(0, 300));
            throw new Error(`HTTP (error ${nombre_fichero}) ${response.status}`);
        }

        try {

            const data = JSON.parse(text);
            console.log('data:', data);   
    
            if(data.success){
                console.log('success is true');   
                console.log(`[ELIMINADO] id_pedido: [${data.id_pedido}] --- nombre: [${data.nombre}]`);
    
                return data;
    
            }else{
                console.log('success is false');
                return data;
            }

        } catch (error) {
            
            console.error(`❌ JSON inválido en ${nombre_fichero}`);
            console.error(text.slice(0, 500));
            console.error('error.name: ', error.name);            
            console.error('error.message: ', error.message);            

            throw new Error(
                `JSON inválido en ${nombre_fichero}`,
                { cause: error }
            );
        }

    } catch (error) {
        console.error('Error en deletePedidoFromBd(): error.message: ', error.message);
    }
}

function pintPedidoActive(){//click en div del contenedor de pedidos que ya están en el DOM
    console.log('=== function pintPedidoActive(e) === ');

    console.log('asignado global --- id_pedido: ', id_pedido);
    
    marcarPedidoComoActive();

    //dejo '==' en vez de '===' porque id_pedido viene como string: "925"
    objPedido = objDataPedidos.arr_data.find(v => v.id_pedido == id_pedido);
    console.log('objPedido: ', objPedido);

    pintPedidoActiveSoloDatos();
}

function marcarPedidoComoActive(){//click en div del contenedor de pedidos que ya están en el DOM
    console.log('=== function marcarPedidoComoActive() === ');
    
    resetDivActive(eid_contenedor_pedidos, 'd_pedido');
    eid_contenedor_pedidos.querySelector(`.d_pedido[data-id_pedido="${id_pedido}"]`)?.classList.add('active');
}


async function loadPedidosAll(){
    console.log('=== function loadPedidosAll() === ');

    objDataPedidos = structuredClone(await getPedidosAll());//se hace copia. objDataPedidosBd se queda con todos los pedidos del bd

    const objDataPint = crearFiltrosAplicadosPedido();
    pintFiltrosAplicados(eid_bl_buscar_pedidos, objDataPint);
    
    // Actualizar visualización
    pintPedidosAll();
}


function crearFiltrosAplicadosPedido(){
    let f_frase_text = '';

    const wr_filtros_aplicados_inner = document.createElement('div');
    wr_filtros_aplicados_inner.className = 'wr_filtros_aplicados_inner';

    if(id_almacen_uso){

        //filtro solo los pedidos del almacen de uso
        filtrarPedidosByAlmacen(id_almacen_uso);
        f_frase_text = `Pedidos de Almacén: ${objAlmacenUso.nombre}`;

        wr_filtros_aplicados_inner.innerHTML = `
            <div class="fa_busqueda">
                <span>Mostrado:</span>
            </div>

            <div class="fa_option">
                <span>Almacén: ${objAlmacenUso.nombre}</span>
            </div>   
        `;
    
    }else{

        f_frase_text = '(Todos pedidos)';

        wr_filtros_aplicados_inner.innerHTML = `
            <div class="fa_busqueda">
                <span>Mostrado:</span>
            </div>

            <div class="fa_option">
                <span>Todos registros</span>
            </div>   
        `;
    }  
        
    const objDataPint = {
        f_frase: f_frase_text,
        f_num: objDataPedidos?.totalRows || 0,
        element_inner: wr_filtros_aplicados_inner,
    }

    return objDataPint;
}


async function pintPedidosAll(){//pintar todos los div de pedidos, o al load o al find
    console.log('=== function pintPedidosAll() === ');
    //si hay id_almacen_uso se pintan solo pedidos de este almacen
    //si no hay id_almacen_uso, se pintan todos pedidos
    
    console.time('time_pintPedidosAlll');

    // if(!objDataPedidos?.arr_data?.length){//si length === 0, entonces no hay pedidos
    //     console.warn('No hay pedidos en objDataPedidos.arr_data');
    //     return;
    // }

    eid_contenedor_pedidos.innerHTML = '';//reset contenedor de pedidos

    const hay_datos = (esObjeto(objDataPedidos) && objDataPedidos.arr_data?.length > 0);//true o false

    if(!hay_datos){
        console.log('no hay datos...');
        //eid_sp_icon_filtro.classList.remove('d-none');//oculto el boton de filtro ya que no hay nada para filtrar

        eid_contenedor_pedidos.innerHTML = `
            <p class="prim">No existe ningún registro de pedido en la base de datos.</p>
        `;
    }

    if(hay_datos){
        console.log('hay datos...');
        
        console.log('objDataPedidos: ', objDataPedidos);        
        
        //eid_titulo_tabla_song.querySelector('b').style.display = 'inline';
        //eid_titulo_tabla_song.querySelector('b').textContent = objDataSongs.arr_data.length;        
        
        //eid_sp_icon_filtro.classList.remove('d-none');//muestro el boton de filtro
        
        /*
        //Parametros para filtrar resultados de buscar
        const contenedor_filtro = eid_d_filter_results;
        const sp_icon_filtro = eid_sp_icon_filtro;
        const el_input = eid_inpt_filter;
        // const selector_items = '.tr_song';//CLASES JUNTOS!. los elementos que se ocultarán, si no cumplen con el filtro
        const selector_items = '.p_song';//CLASES JUNTOS!. los elementos que se ocultarán, si no cumplen con el filtro
        const arr_spans = [
            '.l_title',    
            '.l_title2',    
            '.l_title_note',    
            '.l_id',    
            '.l_idioma',    
            '.l_tune',    
            '.l_tune_transpose',    
            // '.td_id_song',    
            // '.td_numero',    
            // '.td_titulo',    
            // '.td_esquema',    
            // '.td_category',    
            // '.td_songbook',    
            // '.td_idioma',  
            // '.td_tonalidad'
        ];//se buscará texto en cada elemento de estos span's
        addFilterListener(contenedor_filtro, sp_icon_filtro, el_input, selector_items, arr_spans);
        */

        let last_dia_text = '';

        //CREAR DIV'S Y P'S
        //Recorrer pedidos encontradas... 
        objDataPedidos.arr_data.forEach( obj => {
            console.log('obj: ', obj);

            const dia_text = getDiaCompleto(obj.fecha_pedido);
            if(last_dia_text !== dia_text){
                pintSeparadorDia(eid_contenedor_pedidos, dia_text);
                last_dia_text = dia_text;
            }

            pintPedidoOne(obj, 'abajo');//cada div de pedido se pinta al final (abajo)
        });

    }

    console.timeEnd('time_pintPedidosAlll');
   
}


function pintPedidoOne(objPedidoOne, lugar_de_pintar = 'abajo'){//pintar solo un div de un pedido, o al load, o al crear, o al find
    console.log('=== function pintPedidoOne() === ');

    if(!objPedidoOne){
        console.warn('No hay objeto de pedido. no lo puedo pintar');
        return;
    }
    
    const diaSemana_val = convertirToTitleCase(getDiaSemana(objPedidoOne.fecha_pedido));
    const fecha_bd = fechaMySQLLocal('solo_fecha', objPedidoOne.fecha_pedido);
    const fecha_val = convertirFecha(fecha_bd, 'ver','.');//de '2026-10-18' a '18.10.2026'
    const hora_val = fechaMySQLLocal('solo_hora_corta', objPedidoOne.fecha_pedido);
    
    const subtotal_text = (objPedidoOne.subtotal) ? `${objPedidoOne.subtotal} €` : '--' ;
    const iva_total_text = (objPedidoOne.iva_total) ? `${objPedidoOne.iva_total} €` : '--' ;
    const total_text = (objPedidoOne.total) ? `${objPedidoOne.total} €` : '--' ;
    const total_pagado_text = (objPedidoOne.total_pagado) ? `${objPedidoOne.total_pagado} €` : '--' ;

    let cl_iva_incluido = (objPedidoOne.iva_incluido) ? '' : 'd-none';
    let cl_total_pagado = (objPedidoOne.total_pagado) ? '' : 'd-none';
    let cl_wr_kvadrat = '';
    let cl_da_kvadrat = '';
    let da_kvadrat_attr = '';
    let da_kvadrat_html = '';
    let cl_da_has_envio = (objPedidoOne.has_envio) ? '' : 'd-none';
    let da_has_envio_img = (objPedidoOne.has_envio) ? '<img class="btn_img_big" src="./images/envio_coche_white.svg">' : '';
    let cl_titulo = (objPedidoOne.titulo) ? '' : 'd-none';

    const condicion_tiene_taquilla_ocupada = (objPedidoOne.id_taquilla && objPedidoOne.estado_taquilla == 'ocupado');
    const condicion_esta_entregado = (objPedidoOne.estado_pedido == 'entregado');

    if(condicion_tiene_taquilla_ocupada || condicion_esta_entregado ){
        cl_wr_kvadrat = '';
        if(condicion_tiene_taquilla_ocupada){
            cl_da_kvadrat = 'ocupado';
            da_kvadrat_attr = `data-id_taquilla="${objPedidoOne.id_taquilla}"`;
            da_kvadrat_html = `
                <div class="taq_nombre">${objPedidoOne.t_nombre}</div>
                <div class="taq_codigo_apertura ${objPedidoOne.codigo_apertura ? '' : 'd-none'}">${objPedidoOne.codigo_apertura}</div>
            `;
        }        
        if(condicion_esta_entregado){
            da_kvadrat_html = `
                <img class="btn_img" src="./images/icon_ok_green.svg">
            `;
        }
    }else{
        cl_wr_kvadrat = 'd-none';
    }


    const d_pedido = document.createElement('div');
    d_pedido.className = 'd_pedido d_art';
    d_pedido.dataset.id_pedido = objPedidoOne.id_pedido;
    d_pedido.dataset.id_cliente = objPedidoOne.id_cliente;
    d_pedido.dataset.id_taquilla = objPedidoOne.id_taquilla || '';
    d_pedido.dataset.tipo_art = 'pedido';
    d_pedido.innerHTML = `
        <div class="datos_art_outer">
            <div class="datos_pedido datos_art">
                <div class="wr_nombre_fecha">
                    <div class="wr_id_nombre">
                        <div class="da_id">${objPedidoOne.id_pedido}</div>
                        <div class="da_diasem">${diaSemana_val}</div>
                    </div>
                    <div class="da_fechahora">
                        <div class="da_fecha">${fecha_val}</div>
                        <div class="da_hora">${hora_val}</div>
                    </div>
                </div>
                <div class="da_almacen">${escaparHTML(objPedidoOne.a_nombre)}</div>
                <div class="da_nombre">${escaparHTML(objPedidoOne.nombre) || ''} </div>
                <div class="da_tel">${escaparHTML(objPedidoOne.telefono) || '(teléfono no asignado)'}</div>
                <div class="da_titulo ${cl_titulo}">${escaparHTML(objPedidoOne.titulo)}</div>
            </div>

            <div class="wr_datos">
                <div class="art_cols art_col2 wr_kvadrat ${cl_wr_kvadrat}">
                    <div class="da_kvadrat ${cl_da_kvadrat}" ${da_kvadrat_attr}>${da_kvadrat_html}</div>
                </div>
                <div class="art_cols art_col3 wr_bola">
                    <div class="da_bola ${objPedidoOne.estado_pago}">€</div>
                    <div class="da_has_envio ${cl_da_has_envio}">${da_has_envio_img}</div>
                </div>
            </div>

            <div class="art_cols art_col4">
                <div class="da_subtotal ${cl_iva_incluido}">${subtotal_text}</div>
                <div class="da_iva_total ${cl_iva_incluido}">${iva_total_text}</div>
                <div class="da_total">${total_text}</div>
                <div class="da_total_pagado ${cl_total_pagado}">${total_pagado_text}</div>
            </div>
        </div>

        <div class="tres_puntos">
            <img class="btn_img" src="./images/tres_puntos_vertical_white.svg">
        </div>

        <div class="tres_puntos_menu">
            <div class="d_estados">
                <img class="img_acts img_ver" src="./images/estados_capas_white.svg">
            </div>
            <div class="d_ver">
                <img class="img_acts img_ver" src="./images/img_ver_white_24x24.png">
            </div>
            <div class="d_editar">
                <img class="img_acts img_editar" src="./images/img_editar_white_24x24.png">
            </div>
            <div class="d_eliminar">
                <img class="img_acts img_eliminar" src="./images/img_eliminar_white_24x24.png">
            </div>
        </div>    
    `;

    d_pedido.onclick = async (e) => {
        // showToast('warn', '3. p_song clicked en 3755', 1500);//test

        console.log('e.currentTarget: ', e.currentTarget);
        console.log('e.target: ', e.target);

        id_pedido = e.currentTarget.dataset.id_pedido;
        console.log('asigno global --- id_pedido: ', id_pedido);  

        // siempre al clicar en cualquier parte del d_pedido se pinta como activo - revisar si hace falta?...
        // y se muestran datos a la derecha, pero dependiendo de donde se haga clic se muestra una cosa u otra:
        pintPedidoActive();
        

        //tres_puntos
        if(e.target.classList.contains('tres_puntos') || e.target.closest('.tres_puntos')){
            console.log('clic en el boton de opciones (tres puntos)');
            e.stopPropagation();//evito que el click se propague al document y cierre el modal si está abierto

            const tresPuntos = e.target.closest('.tres_puntos');

            //elemento clickeado es el 'tres_puntos'
            if (tresPuntos) {
                hideShowTresPuntosMenu(tresPuntos);
                return;
            }

            const menuShown = document.querySelector('.tres_puntos_menu.shown');

            if (menuShown && !menuShown.contains(e.target)) {
                menuShown.classList.remove('shown');
            }
            
        }else {
            console.log('clic fuera de (tres puntos)');

            let mostrar_por_defecto = false;
            let mostrar_estados = false;
            let mostrar_ver = false;
            let mostrar_editar = false;
            let mostrar_eliminar = false;

            //clic dentro de d_pedido y click fuera de tres_puntos_menu -> ver
            if(!e.target.classList.contains('tres_puntos_menu') && !e.target.closest('.tres_puntos_menu')){

                console.log('clic dentro de d_pedido y click fuera de tres_puntos_menu -> ver');
                mostrar_por_defecto = true;

                const click_en_da_kvadrat = e.target.classList.contains('da_kvadrat');
                const click_en_taq_nombre = e.target.classList.contains('taq_nombre');
                const click_en_taq_codigo_apertura  = e.target.classList.contains('taq_codigo_apertura');

                //click en kvadrat de taquilla
                if(click_en_da_kvadrat || click_en_taq_nombre || click_en_taq_codigo_apertura){
                    id_taquilla = e.currentTarget.dataset.id_taquilla || null;
                    id_taquilla = Number(id_taquilla);
                    console.log('asigno global --- id_taquilla: ', id_taquilla);
                    
                    if(id_taquilla){
                        verTaquilla(id_taquilla);
                        return;
                    }
                }
            
            }else{//click dentro de tres_puntos_menu 
                
                //id_pedido - MIRAR SI HACE FALTA PARA LUEGO!!!
                // if(e.target.classList.contains('l_id') || e.target.closest('.l_id')){//clic en el id_song
                //     console.log('clic en el id de la cancion'); 
                //     showBlockName('esquema');
                //     showVklad(document.getElementById('btn_select_slide'),'select_slide');
                // }
                
                if(e.target.classList.contains('d_ver') || e.target.closest('.d_ver')){//clic en el boton de ver
                    console.log('clic en el boton de ver');
                    mostrar_ver = true;
                }
                else if(e.target.classList.contains('d_estados') || e.target.closest('.d_estados')){//clic en el boton de estados
                    console.log('clic en el boton de estados');
                    mostrar_estados = true;
                }
                else if(e.target.classList.contains('d_editar') || e.target.closest('.d_editar')){//clic en el boton de editar
                    console.log('clic en el boton de editar');
                    mostrar_editar = true;
                }
                else if(e.target.classList.contains('d_eliminar') || e.target.closest('.d_eliminar')){//clic en el boton de eliminar
                    console.log('clic en el boton de eliminar');
                    mostrar_eliminar = true;
                }

            }

            //acción
            if(mostrar_por_defecto || mostrar_ver){
                openModal('full','Pedido actual',null,'buildPedido',true,'ver');
            }
            else if(mostrar_estados){
                openModal('full','Editar Estados del Pedido actual',null,'buildPedido',true,'editar_estados');
            }
            else if(mostrar_editar){
                openModal('full','Editar Pedido actual',null,'buildPedido',true,'editar');
            }
            else if(mostrar_eliminar){
                openModal('full','Eliminar Pedido actual',null,'buildPedido',true,'eliminar');
            }
        }                
        
    }

    if(lugar_de_pintar == 'abajo'){
        eid_contenedor_pedidos.append(d_pedido);
    }else if(lugar_de_pintar == 'arriba'){
        eid_contenedor_pedidos.prepend(d_pedido);
    }
}

async function findWordsPedido(){
    console.log('=== async function findWordsPedido() ===');
    console.time('time_findWordsPedido');

    const eid_inpt_find_pedido = document.getElementById('inpt_find_pedido');
    const eid_modo_pedido = document.getElementById('modo_pedido');
    const eid_buscar_en_pedido = document.getElementById('buscar_en_pedido');
    const eid_regs_finded_pedido = document.getElementById('regs_finded_pedido');

    let words_input_trimed = eid_inpt_find_pedido.value.trim();
    let words_input = normalizeSearchText(words_input_trimed);//quito espacios duplicados, puntuacion, tildes etc...
    let modo = eid_modo_pedido.value;
    let buscar_en = eid_buscar_en_pedido.value;
    //console.log('--- words_input: ', words_input);

    if(words_input == ''){
        console.log('1. no has introducido nada....');
        let aviso_text = `<p>No has introducido nada en el campo de búsqueda. Por favor, introduce texto para buscar.</p>`;
            
        showToast('warn', aviso_text, 50, 'center', true, 'Rellena el campo de búsqueda');
        return;
    }
    
    //reasigno arr_words global
    if(words_input.includes(' ')){
        arr_words = words_input.split(' ');
    }else{
        arr_words = [words_input];
    }

    if(arr_words.length === 0){
        console.log('2. no has introducido nada....');
        let aviso_text = `<p>No has introducido nada en el campo de búsqueda. Por favor, introduce texto para buscar.</p>`;
            
        showToast('warn', aviso_text, 50, 'center', true, 'Rellena el campo de búsqueda');
        return;
    }

    let filtro = {};

    if(id_almacen_uso){
        filtro.id_almacen = {
            operador: '=',//muestro solo de almacen uso aki siempre 
            valor: id_almacen_uso
        }    
    }

    objFindParamsPedido.filtro = filtro;  
    objFindParamsPedido.words_input = words_input;
    objFindParamsPedido.modo = modo;
    objFindParamsPedido.buscar_en = buscar_en;
    objFindParamsPedido.findedRows = 0;//por defecto '0' luego lo actualizo si hay coincidencias

    objDataPedidosFinded = await getDataPedidosFromBdByFind(objFindParamsPedido);
    console.log('objDataPedidosFinded: ', objDataPedidosFinded); 
    
    const hay_coincidencias = (esObjeto(objDataPedidosFinded) && objDataPedidosFinded.arr_data?.length > 0);//true o false
    
    //si no hay nada...
    if(!hay_coincidencias){
        console.log('no hay coincidencias...');
        //eid_sp_icon_filtro.classList.remove('d-none');//oculto el boton de filtro ya que no hay nada para filtrar
        
        objFindParamsPedido.findedRows = 0;

        eid_regs_finded_pedido.classList.remove('d-none');
        eid_regs_finded_pedido.innerHTML = `
            <p class="prim">
                No se han encontrado resultados para "<b>${words_input_trimed}</b>" con los criterios de búsqueda seleccionados. 
                <br><br> 
                Prueba a modificarlos o a utilizar otros términos de búsqueda.
            </p>
        `;
    }

    //si hay pedidos...
    if(hay_coincidencias){
        console.log('hay coincidencias...'); 
        
        objFindParamsPedido.findedRows = objDataPedidosFinded.arr_data.length;
                
        //Resultado de búsqueda
        eid_regs_finded_pedido.classList.remove('d-none');
        eid_regs_finded_pedido.innerHTML = `
            <div class="wr_num_regs">
                <div class="title_regs_finded">Registros encontrados: </div>
                <div class="num_regs_finded">${objDataPedidosFinded.arr_data.length}</div>
            </div>
            <button id="btn_mostrar_finded_pedido" class="btn btn_big mostrar_finded">Mostrar</button>
        `;

        //click en div
        eid_regs_finded_pedido.onclick = (e) => {
            
            if(e.target.id === 'btn_mostrar_finded_pedido') {
                console.log('clic en btn_mostrar_finded_pedido');
                console.log('mostrar clicked -> reasigno objDataPedidos desde objDataPedidosFinded'); 
                
                //Clono objeto
                objDataPedidos = structuredClone(objDataPedidosFinded);
                console.log('objDataPedidos: ', objDataPedidos);

                const modo_val = objModoBusquedaPedido[`modo${objFindParamsPedido.modo}`].titulo;
                const buscar_en_val = objBuscarEnBusquedaPedido[`buscar_en${objFindParamsPedido.buscar_en}`].titulo;

                let div_almacen_html = '';

                if(id_almacen_uso){
                    div_almacen_html = `
                        <div class="fa_option">
                            <span>Almacén: ${objAlmacenUso.nombre}</span>
                        </div>
                    `;
                }

                const wr_filtros_aplicados_inner = document.createElement('div');
                wr_filtros_aplicados_inner.className = 'wr_filtros_aplicados_inner';
                wr_filtros_aplicados_inner.innerHTML = `
                    <div class="fa_busqueda">
                        <span>Tu búsqueda:</span>
                    </div>
            
                    <div class="fa_option">
                        <span>${modo_val}</span>
                    </div>   

                    <div class="fa_option">
                        <span>${buscar_en_val}</span>
                    </div>
                    ${div_almacen_html}
                `;

                const objDataPint = {
                    f_frase: objFindParamsPedido.words_input,
                    f_num: objFindParamsPedido.findedRows,
                    element_inner: wr_filtros_aplicados_inner,
                }

                pintFiltrosAplicados(eid_bl_buscar_pedidos, objDataPint);               
                                
                pintPedidosAll();
                closeModal(null,true);
            }
        }
        
        //eid_sp_icon_filtro.classList.remove('d-none');//muestro el boton de filtro ?
        
        /*
        //Parametros para filtrar resultados de buscar
        const contenedor_filtro = eid_d_filter_results;
        const sp_icon_filtro = eid_sp_icon_filtro;
        const el_input = eid_inpt_filter;
        // const selector_items = '.tr_song';//CLASES JUNTOS!. los elementos que se ocultarán, si no cumplen con el filtro
        const selector_items = '.p_song';//CLASES JUNTOS!. los elementos que se ocultarán, si no cumplen con el filtro
        const arr_spans = [
            '.l_title',    
            '.l_title2',    
            '.l_title_note',    
            '.l_id',    
            '.l_idioma',    
            '.l_tune',    
            '.l_tune_transpose',    
            // '.td_id_song',    
            // '.td_numero',    
            // '.td_titulo',    
            // '.td_esquema',    
            // '.td_category',    
            // '.td_songbook',    
            // '.td_idioma',  
            // '.td_tonalidad'
        ];//se buscará texto en cada elemento de estos span's
        addFilterListener(contenedor_filtro, sp_icon_filtro, el_input, selector_items, arr_spans);
        */      

    }

    await update_objFindParamsPedido();

    console.timeEnd('time_findWordsPedido');
}

async function getPedidosAll(){
    console.log('=== async function getPedidosAll() ===');
    //console.time('time_getPedidosAll');

    objDataPedidosBd = await getDataPedidosAllFromBd();//la funcion que saca todos los pedido para pintarlo
    console.log('objDataPedidosBd: ', objDataPedidosBd);

    //console.timeEnd('time_getPedidosAll');
    return objDataPedidosBd;
}

async function crear_objDataPedidos(){
    console.log('=== function crear_objDataPedidos() ===');
    console.time('time_crear_objDataPedidos');

    objDataPedidos = await getDataPedidosAllFromBd();
    console.log(`objDataPedidos: `, objDataPedidos);

    console.timeEnd('time_crear_objDataPedidos');
}

async function getDataPedidosAllFromBd(){//sacar TODOS los pedidos para rellenar contenedor_pedidos
    console.log('=== function getDataPedidosAllFromBd() ===');

    try {

        const nombre_fichero = 'obtener_datos_pedidos_all.php';
        
        const response = await fetch(`../app/php/datos/pedido/${nombre_fichero}`, {
            method: 'POST' //usare POST. no mando ningun dato. no hay que poner ni headers, ni body
        });

        if (!response.ok) {
            throw new Error('Error al obtener datos');
        }

        const text = await response.text();

        if(!text.trim()) {
            throw new Error('Respuesta vacía del servidor');
        }

        console.log('text:', text);

        if(!response.ok){
            console.error('❌ HTTP ERROR', response.status);
            console.error(text.slice(0, 300));
            throw new Error(`HTTP (error ${nombre_fichero}) ${response.status}`);
        }

        try {

            const data = JSON.parse(text);
            console.log('data:', data);   
    
            if (data.success) {
                console.log('success is true');

                let arr_data = data.arr_data;
                console.log(`arr_data: `, arr_data);

                return data;        
                
            } else {

                console.log('success is false');
                return 'no_hay_datos';                         
    
            }

        } catch (error) {
            
            console.error(`❌ JSON inválido en ${nombre_fichero}`);
            console.error(text.slice(0, 500));
            console.error('error.name: ', error.name);            
            console.error('error.message: ', error.message);            

            throw new Error(
                `JSON inválido en ${nombre_fichero}`,
                { cause: error }
            );
        }

    } catch (error) {
        console.error('Error en getDataPedidosAllFromBd(): error.message: ', error.message);
    }
}

function buildBuscarPedido(){
    console.log('=== function buildBuscarPedido() ===');

    console.log('objPedido: ', objPedido);

    eid_bl_modalFullInner.innerHTML = '';//reset


    const wr_args_busqueda = document.createElement('div');
    wr_args_busqueda.className = 'wr_args_busqueda d_flex_col';
    wr_args_busqueda.innerHTML = `
        <div class="wr_nav">
            <div class="wr_inpt_x">
                <input
                    id="inpt_find_pedido"
                    class="inpt_vvod"
                    type="text"
                    placeholder="Introduce una palabra o frase para buscar..."
                    data-dic=""
                    value="${objFindParamsPedido?.words_input || ''}">
                <div class="clear_inpt" onclick="clear_inpt('find_pedido')">&times;</div>
            </div>

            <button id="btn_ok_find" class="btn_search" title="Buscar" onclick="findWordsPedido()">
                <img class="btn_img" src="./images/search_zoom_icon_white.svg"><!--Find-->
            </button>

        </div><!--/.wr_nav-->  
    
    
        <div class="wr_sel_opt_find m_0">
            <h5>Modo de búsqueda</h5>
            <select id="modo_pedido" class="sel_opt_find">
                <option value="1">1) Palabras PARCIALES, cualquier orden</option>
                <option value="2">2) Palabras EXACTAS, cualquier orden</option>

                <option value="3">3) Coincidir al menos una palabra PARCIAL, cualquier orden</option>
                <option value="4">4) Coincidir al menos una palabra EXACTA, cualquier orden</option>

                <option value="5">5) Palabras PARCIALES, respetando orden</option>
                <option value="6">6) Palabras EXACTAS, respetando orden</option>

                <option value="7">7) Frase EXACTA</option>
            </select>

            <div id="modo_exp_ej" class="wr_btns_exp_ej">
                <botton class="btn btn_exp_ej" data-tipo_btn="exp">Explicación</botton>
                <botton class="btn btn_exp_ej" data-tipo_btn="ej">Ejemplo</botton>
            </div>

        </div>

        <div class="wr_sel_opt_find">
            <h5>Buscar en</h5>
            <select id="buscar_en_pedido" class="sel_opt_find">
                <option value="1">1) Todos los campos por defecto disponibles (rápido)</option>
                <option value="2">2) Todos los campos disponibles (lento)</option>
                <option value="3">3) Todos los campos de texto disponibles</option>
                <option value="4">4) Todos los campos de números disponibles</option>
                <option value="5">5) Sólo el identificador de pedido</option>
                <option value="6">6) Sólo el nombre del cliente</option>
                <option value="7">7) Sólo el teléfono del cliente</option>
            </select>

            <div id="buscar_en_exp_ej" class="wr_btns_exp_ej">
                <botton class="btn btn_exp_ej" data-tipo_btn="exp">Explicación</botton>
                <botton class="btn btn_exp_ej" data-tipo_btn="ej">Ejemplo</botton>
            </div>

        </div>

        <div id="regs_finded_pedido" class="regs_finded">
            <!-- aki Registros encontrados: -->    
        </div>

    `;

    //input
    const eid_inpt_find = wr_args_busqueda.querySelector('#inpt_find_pedido');
    
    //modo
    const eid_modo_pedido = wr_args_busqueda.querySelector('#modo_pedido');
    const eid_modo_exp_ej = wr_args_busqueda.querySelector('#modo_exp_ej');

    //hago seleccionado opcion segun el parametros guardados en objFindParamsPedido
    eid_modo_pedido.value = objFindParamsPedido?.modo || 1 ;

    eid_modo_pedido.onchange = async (e) => {
        findWordsPedido();
    }

    eid_modo_exp_ej.onclick = (e) => {
        const tipo_btn = e.target.dataset.tipo_btn;
        console.log('tipo_btn: ', tipo_btn);
        
        let aviso_text = '';

        if(tipo_btn === 'exp'){//Explicación
            aviso_text = objModoBusquedaPedido[`modo${objFindParamsPedido.modo}`].desc_full;
            showToast('warn', aviso_text, 50, 'center', true, 'Explicación');
        }

        if(tipo_btn === 'ej'){//Ejemplo
            aviso_text = objModoBusquedaPedido[`modo${objFindParamsPedido.modo}`].ejemplo;
            showToast('warn', aviso_text, 50, 'center', true, 'Ejemplo');
        }
    }

    //buscar_en
    const eid_buscar_en_pedido = wr_args_busqueda.querySelector('#buscar_en_pedido');
    const eid_buscar_en_exp_ej = wr_args_busqueda.querySelector('#buscar_en_exp_ej');
    
    //hago seleccionado opcion segun el parametros guardados en objFindParamsPedido
    eid_buscar_en_pedido.value = objFindParamsPedido?.buscar_en || 1 ;
    
    eid_buscar_en_exp_ej.onclick = (e) => {
        const tipo_btn = e.target.dataset.tipo_btn;
        console.log('tipo_btn: ', tipo_btn);

        let aviso_text = '';

        if(tipo_btn === 'exp'){//Explicación
            aviso_text = objBuscarEnBusquedaPedido[`buscar_en${objFindParamsPedido.buscar_en}`].desc_full;
            showToast('warn', aviso_text, 50, 'center', true, 'Explicación');
        }

        if(tipo_btn === 'ej'){//Ejemplo
            aviso_text = objBuscarEnBusquedaPedido[`buscar_en${objFindParamsPedido.buscar_en}`].ejemplo;
            showToast('warn', aviso_text, 50, 'center', true, 'Ejemplo');
        }
    }

    eid_buscar_en_pedido.onchange = async (e) => {
        findWordsPedido();
    }


    //al teclear texto en la busqueda de pedido
    let timeoutFindPedido;

    eid_inpt_find.oninput = (e) => {
        console.log('=== listener --- eid_inpt_find input');
    
        const input_val = e.currentTarget.value.trim();
        console.log('input_val: ', input_val);
    
        clearTimeout(timeoutFindPedido);
    
        //permito buscar incluso al teclear 1 carácter
        // if(input_val.length < 3){
        //     return;
        // }
    
        timeoutFindPedido = setTimeout(async () => {
            await findWordsPedido();
        }, 400);
    };

    eid_bl_modalFullInner.append(wr_args_busqueda);

    console.log('fin func');
}

function hayCriteriosBusqueda(objParams) {
    console.log('=== function hayCriteriosBusqueda() ===');

    return typeof objParams.words_input === 'string'
        && objParams.words_input.trim() !== '';
}

function hayCriteriosFiltro(objParams) {
    console.log('=== function hayCriteriosFiltro() ===');

    return Object.entries(objParams).some(([clave, valor]) => {

        // Ignorar parámetros que no son criterios de búsqueda
        if (['modo', 'buscar_en'].includes(clave)) {
            return false;
        }

        // Arrays
        if (Array.isArray(valor)) {
            return valor.length > 0;
        }

        // Valores de texto, números, fechas, etc.
        return valor !== '' && valor !== null && valor !== undefined;
    });
}

async function getDataPedidosFromBdByFind(objParams){
    console.log('=== function getDataPedidosFromBdByFind(objParams) ===');

    let {words_input, modo, buscar_en} = objParams;

    try {
        
        if(!hayCriteriosBusqueda(objParams) && !hayCriteriosFiltro(objParams)){
            const text_aviso = 'No hay todos los parametros necesarios para la búsqueda o filtro. Introduce el texto o indica parámetros.';
            showToast('warn', text_aviso, 1000, 'center');
            return;
        }

        const nombre_fichero = 'obtener_datos_pedidos_by_find.php';
               
        const response = await fetch(`../app/php/datos/pedido/${nombre_fichero}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json', // Especificar el tipo de contenido como JSON
            },
            body: JSON.stringify(objParams), // Convertir los datos a formato JSON
        });

        const text = await response.text();

        if(!text.trim()) {
            throw new Error('Respuesta vacía del servidor');
        }

        console.log('text:', text);

        if(!response.ok){
            console.error('❌ HTTP ERROR', response.status);
            console.error(text.slice(0, 300));
            throw new Error(`HTTP (error ${nombre_fichero}) ${response.status}`);
        }

        try {

            const data = JSON.parse(text);
            console.log('data:', data);   
    
            if (data.success) {
                console.log('success is true');

                let arr_data = data.arr_data;
                console.log(`arr_data: `, arr_data);

                return data;        
                
            } else {

                console.log('success is false');
                return 'no_hay_datos';                         
    
            }

        } catch (error) {
            
            console.error(`❌ JSON inválido en ${nombre_fichero}`);
            console.error(text.slice(0, 500));
            console.error('error.name: ', error.name);            
            console.error('error.message: ', error.message);            

            throw new Error(
                `JSON inválido en ${nombre_fichero}`,
                { cause: error }
            );
        }

    } catch (error) {
        console.error('Error en getDataPedidosFromBdByFind(): error.message: ', error.message);
    }
}

function pintPedidoActiveSoloDatos(){
    console.log('=== function pintPedidoActiveSoloDatos() === ');

    if(!objPedido){
        alert('no hay objPedido');
        return;
    }

    const d_pedido = eid_contenedor_pedidos.querySelector(`.d_pedido[data-id_pedido="${objPedido.id_pedido}"]`);
    console.log('d_pedido: ', d_pedido);
    
    if(!d_pedido){
        console.log('no hay d_pedido. no actualizo d_pedido...');
        return;
    }

    //elementos
    const div_da_diasem = d_pedido.querySelector('.da_diasem');
    const div_da_fecha = d_pedido.querySelector('.da_fecha');
    const div_da_hora = d_pedido.querySelector('.da_hora');

    const div_da_nombre = d_pedido.querySelector('.da_nombre');
    const div_da_tel = d_pedido.querySelector('.da_tel');
    const div_da_titulo = d_pedido.querySelector('.da_titulo');
    
    const div_wr_kvadrat = d_pedido.querySelector('.wr_kvadrat');
    const div_da_kvadrat = d_pedido.querySelector('.da_kvadrat');

    const div_da_bola = d_pedido.querySelector('.da_bola');
    const div_da_has_envio = d_pedido.querySelector('.da_has_envio');

    const div_da_subtotal = d_pedido.querySelector('.da_subtotal');
    const div_da_iva_total = d_pedido.querySelector('.da_iva_total');
    const div_da_total = d_pedido.querySelector('.da_total');
    const div_da_total_pagado = d_pedido.querySelector('.da_total_pagado');

    //datos
    const diaSemana_val = convertirToTitleCase(getDiaSemana(objPedido.fecha_pedido));
    const fecha_bd = fechaMySQLLocal('solo_fecha', objPedido.fecha_pedido);
    const fecha_val = convertirFecha(fecha_bd, 'ver','.');//de '2026-10-18' a '18.10.2026'
    const hora_val = fechaMySQLLocal('solo_hora_corta', objPedido.fecha_pedido);

    const subtotal_text = (objPedido.subtotal) ? `${objPedido.subtotal} €` : '--' ;
    const iva_total_text = (objPedido.iva_total) ? `${objPedido.iva_total} €` : '--' ;
    const total_text = (objPedido.total) ? `${objPedido.total} €` : '--' ;
    const total_pagado_text = (objPedido.total_pagado) ? `${objPedido.total_pagado} €` : '--' ;

    let cl_iva_incluido = (objPedido.iva_incluido) ? '' : 'd-none';
    let cl_wr_kvadrat = '';
    let cl_da_kvadrat = '';
    let da_kvadrat_html = '';
    let cl_da_has_envio = (objPedido.has_envio) ? '' : 'd-none';
    let da_has_envio_img = (objPedido.has_envio) ? '<img class="btn_img_big" src="./images/envio_coche_white.svg">' : '';

    const condicion_tiene_taquilla_ocupada = (objPedido.id_taquilla && objPedido.estado_taquilla == 'ocupado');
    const condicion_esta_entregado = (objPedido.estado_pedido == 'entregado');

    if(condicion_tiene_taquilla_ocupada || condicion_esta_entregado ){
        cl_wr_kvadrat = '';
        if(condicion_tiene_taquilla_ocupada){
            cl_da_kvadrat = 'ocupado';
            da_kvadrat_html = `
                <div class="taq_nombre">${objPedido.t_nombre}</div>
                <div class="taq_codigo_apertura ${objPedido.codigo_apertura ? '' : 'd-none'}">${objPedido.codigo_apertura}</div>
            `;
        }        
        if(condicion_esta_entregado){
            da_kvadrat_html = `
                <img class="btn_img" src="./images/icon_ok_green.svg">
            `;
        }
    }else{
        cl_wr_kvadrat = 'd-none';
    }


    //diasemana
    div_da_diasem.textContent = diaSemana_val;
    div_da_diasem.classList.remove('d-none');//muestro tenga o no diasemana

    //nombre
    div_da_nombre.textContent = objPedido.nombre || '';
    div_da_nombre.classList.remove('d-none');//muestro tenga o no el nombre

    //telefono
    div_da_tel.textContent = objPedido.telefono || '(nombre no asignado)';
    div_da_tel.classList.toggle('d-none', !objPedido.telefono);//si tiene -> lo muestra, si no tiene -> oculta
    
    //titulo
    div_da_titulo.textContent = objPedido.titulo || '(sin título)';
    div_da_titulo.classList.toggle('d-none', !objPedido.titulo);//si tiene -> lo muestra, si no tiene -> oculta

    //taquilla
    div_wr_kvadrat.className = `art_cols art_col2 wr_kvadrat ${cl_wr_kvadrat}`;
    div_da_kvadrat.className = `da_kvadrat ${cl_da_kvadrat}`;//muestro bg rojo solo con ocupado
    div_da_kvadrat.innerHTML = da_kvadrat_html;

    //has_envio
    div_da_has_envio.className = `da_has_envio ${cl_da_has_envio}`;
    div_da_has_envio.innerHTML = da_has_envio_img;

    //estado_pago
    div_da_bola.className = `da_bola ${objPedido.estado_pago}`;//muestro bola con bg color

    //subtotal
    div_da_subtotal.textContent = subtotal_text;
    //div_da_subtotal.classList.remove('d-none');//muestro tenga o no el subtotal
    div_da_subtotal.classList.toggle('d-none', !objPedido.iva_incluido);

    //iva_total
    div_da_iva_total.textContent = iva_total_text;
    //div_da_iva_total.classList.remove('d-none');//muestro tenga o no iva_incluido
    div_da_iva_total.classList.toggle('d-none', !objPedido.iva_incluido);

    //total
    div_da_total.textContent = total_text;
    div_da_total.classList.remove('d-none');//muestro tenga o no el subtotal

    //total_pagado
    div_da_total_pagado.textContent = total_pagado_text;
    div_da_total_pagado.classList.toggle('d-none', !objPedido.total_pagado);

    //comentario
    //div_da_com.textContent = objPedido.comentario || '(sin comentario)';
    //si '!objPedido.comentario' es true  (no tiene comentario) -> pone  'd-none' -> oculta
    //si '!objPedido.comentario' es false (sí tiene comentario) -> quita 'd-none' -> muestra
    //div_da_com.classList.toggle('d-none', !objPedido.comentario);

}

async function getDataPedidoFromBd(id_pedido){
    console.log('=== function getDataPedidoFromBd() ===');

    try {
        
        if(!hay_id(id_pedido, 'id_pedido', 'getDataPedidoFromBd()')){
            return; // <- se detiene aquí si no hay id_pedido
        }

        const nombre_fichero = 'obtener_datos_pedido_one.php';
     
        const response = await fetch(`../app/php/datos/pedido/${nombre_fichero}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json', // Especificar el tipo de contenido como JSON
            },
            body: JSON.stringify({
                id_pedido: id_pedido
            }), // Convertir los datos a formato JSON
        });

        const text = await response.text();

        if(!text.trim()) {
            throw new Error('Respuesta vacía del servidor');
        }
        console.log('text:', text);

        if(!response.ok){
            console.error('❌ HTTP ERROR', response.status);
            console.error(text.slice(0, 300));
            throw new Error(`HTTP (error ${nombre_fichero}) ${response.status}`);
        }

        try {
            const data = JSON.parse(text);
            console.log('data:', data);
    
            if (data.success) {
                console.log('success is true');
                return data;    
            } else {
                console.log('success is false');
                return 'no_hay_datos';              
            }

        } catch (error) {
            
            console.error(`❌ JSON inválido en ${nombre_fichero}`);
            console.error(text.slice(0, 500));
            console.error('error.name: ', error.name);            
            console.error('error.message: ', error.message);            

            throw new Error(
                `JSON inválido en ${nombre_fichero}`,
                { cause: error }
            );
        }

    } catch (error) {
        console.error('Error en getDataPedidoFromBd(): error.message: ', error.message);
    }
}

async function update_objFindParamsPedido(){
    console.log('=== function update_objFindParamsPedido() ===');

    obj_ajustes.objFindParamsPedido = objFindParamsPedido;
    await update_obj_ajustes();
}


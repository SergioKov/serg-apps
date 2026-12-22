function buildModalFiltrarPedidos(input_concepto, input_tipo) {
    console.log('=== function buildModalFiltrarPedidos() ===');

    // if(!input_concepto || !input_tipo){
    //     alert('no hay inputs necesarios para guardar el concepto seleccionado. No puedo continuar.');
    //     return;
    // }

    const titulo_head = 'Filtrar pedidos';

    const contenido = document.createElement('div');
    contenido.className = 'zzz_new';//luego mirar si lo cambio

    let cl_d_limpiar_input = 'd-flex';

    contenido.innerHTML = `
        <div class="d_title_form">
            <div>&nbsp;</div>
            <div class="btn btn_mostrar_todos">Mostrar todos</div>
        </div>

        <form>

            <div class="wr_input_data_buscar form_group wr_input_general">
                <div class="d_limpiar_input ${cl_d_limpiar_input}" onclick="limpiarInput('#buscar_pedido')">
                    <img src="images/x_white.png">
                </div>
                <input id="buscar_pedido" type="text" name="buscar_pedido" required="" placeholder=" " value="">
                <label for="buscar_pedido">Buscar pedido por palabras</label>
            </div>
        
        </form>

        <div id="regs_filtered_pedido" class="wr_block_find d-none">
            <!-- aki divs de pedidos encontrados -->
        </div>




        <div class="wr_d_almacenes">
            <h5>Almacen</h5>
            <div id="d_almacenes_filter" class="wr_varios_btns">
                <!-- akitodos almacenes -->
                <div class="dbtn" data-value="22">test</div>
                <div class="dbtn" data-value="19">Getafe</div>
                <div class="dbtn" data-value="17">Otro almacén</div>
                <div class="dbtn" data-value="2">Fuenlabrada</div>
                <div class="dbtn" data-value="1">Alcorcón</div>
            </div>
        </div>
    `;

    //==========================================================================//
    // start - variables
    //==========================================================================//

    const d_almacenes_filter = contenido.querySelector('#d_almacenes_filter');

    
    




    const btn_mostrar_todos = contenido.querySelector('.btn_mostrar_todos');
    btn_mostrar_todos.onclick = async () => {
        console.log('muestro todos pedidos');
        await filtrarPedidos(find_by = 'all', modal2);
    };

    //al teclear texto en la busqueda de pedido
    let timeoutBuscarPedido;

    // buscar_pedido
    const input_buscar_pedido = contenido.querySelector('#buscar_pedido');
    input_buscar_pedido.oninput = (e) => {
        console.log('=== listener --- input_buscar_pedido');
    
        const input_val = e.currentTarget.value.trim();
        console.log('input_val: ', input_val);
    
        clearTimeout(timeoutBuscarPedido);
    
        //no permito buscar al teclear menos de 2 carácteres
        if(input_val.length < 2){
            return;
        }
    
        timeoutBuscarPedido = setTimeout(async () => {
            await filtrarPedidos(find_by = 'words', modal2);
        }, 400);
    };

    // Mostrar el modal (y añadir al DOM) y guardar la referencia en modal2
    const modal2 = showModal2Content({
        titulo: titulo_head,
        overlay_position: 'top',
        contenido: contenido,
        cerrar_exterior: true
    });

    //Almacenes
    pintAlmacenesAllForFilter(d_almacenes_filter, modal2);//si no hay, pinta aviso

    //despues de añadir al DOM uso .focus()
    requestAnimationFrame(() => {
        modal2.modal2_body.querySelector('#buscar_pedido')?.focus();
    });
}


function pintAlmacenesAllForFilter(contenedor, modal2){
    console.log('=== function pintAlmacenesAllForFilter() === '); 

    if(!contenedor){
        return;
    }

    contenedor.innerHTML = '';//reset contenedor de almacenes

    const hay_datos = (esObjeto(objDataAlmacenes) && objDataAlmacenes.arr_data?.length > 0);//true o false

    if(!hay_datos){
        console.log('no hay datos...');
        contenedor.innerHTML = `
            <p class="prim">No existe ningún registro de almacén.</p>
        `;
    }


    if(hay_datos){
        console.log('hay datos...');
        console.log('objDataAlmacenes: ', objDataAlmacenes); 
        
        const arr_todos_ids = objDataAlmacenes.arr_data.map(v => v.id_almacen);       

        //boton para mostrar todos almacenes
        const dbtn_almacen_todos = document.createElement('div');
        dbtn_almacen_todos.className = 'dbtn';
        dbtn_almacen_todos.dataset.value = 'todos';
        dbtn_almacen_todos.textContent = 'Todos';
        dbtn_almacen_todos.onclick = async () => {
            toggleAlmacenFilterAll(objFilterParamsPedido);
            pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_id_almacen, arr_todos_ids);
            await filtrarPedidos(find_by = 'filter_params', modal2);
        }
        // Añado al DOM
        contenedor.append(dbtn_almacen_todos);

        //pintar taquillas según almacén
        objDataAlmacenes.arr_data.forEach(objAlmacen => {

            console.log('objAlmacen: ', objAlmacen); 

            const id_almacen = objAlmacen.id_almacen;

            //creo boton de almacén según almacen
            const dbtn_almacen = document.createElement('div');
            dbtn_almacen.className = 'dbtn';
            dbtn_almacen.dataset.value = id_almacen;
            dbtn_almacen.textContent = objAlmacen.nombre;
            dbtn_almacen.onclick = async () => {
                toggleAlmacenFilter(objFilterParamsPedido, id_almacen);
                pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_id_almacen, arr_todos_ids);
                await filtrarPedidos(find_by = 'filter_params', modal2);
            }

            // Añado al DOM
            contenedor.append(dbtn_almacen);
        });
    }


}  

function toggleAlmacenFilter(objFilterParams, id_almacen) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento

    id_almacen = Number(id_almacen);

    const index = objFilterParams.arr_id_almacen.indexOf(id_almacen);

    if (index === -1) {
        // No existe: añadir
        objFilterParams.arr_id_almacen.push(id_almacen);
    } else {
        // Ya existe: eliminar
        objFilterParams.arr_id_almacen.splice(index, 1);
    }
}


function toggleAlmacenFilterAll(objFilterParams) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento
    const arr_todos_ids = objDataAlmacenes.arr_data.map(v => v.id_almacen);

    if (objFilterParams.arr_id_almacen.length > 0) {
        objFilterParams.arr_id_almacen = [];
    } else {
        objFilterParams.arr_id_almacen = arr_todos_ids;
    }    
}


function pintDivSelectedAllFilter(contenedor, arr_valores, arr_todos_ids, class_element = 'dbtn'){
    console.log('=== function pintDivSelectedAllFilter() ===');

    const todosSeleccionados = (arr_valores.length === arr_todos_ids.length);//true o false

    const elementosAll = contenedor.querySelectorAll(`.${class_element}`);
    let elemento_to_scroll;

    elementosAll.forEach(elemento => {
        const valor = elemento.dataset.value;

        if (valor === 'todos') {
            elemento.classList.toggle('active', todosSeleccionados);
        } else {
            //si arr_valores.includes(Number(valor)) == true, se marca en 'active'; else => se quita 'active'
            elemento.classList.toggle('active', arr_valores.includes(Number(valor)));
        }
    });
}



async function filtrarPedidos(find_by = 'words', referencia_modal){//buscar por palabras o todos
    console.log('=== async function filtrarPedidos() ===');
    console.time('time_filtrarPedidos');

    const eid_inpt_find_pedido = referencia_modal.modal2.querySelector('#buscar_pedido');
    const eid_regs_filtered_pedido = referencia_modal.modal2.querySelector('#regs_filtered_pedido');

    let words_input_trimed = eid_inpt_find_pedido.value.trim();
    let words_input = normalizeSearchText(words_input_trimed);//quito espacios duplicados, puntuacion, tildes etc...
    let modo = 3;//eid_modo_pedido.value;
    let buscar_en = 1;//eid_buscar_en_pedido.value;
    //console.log('--- words_input: ', words_input);
    
    let filtro = {};

    /*
    
    filtro.tipo_concepto = {
        operador: '!=',
        valor: ''
    }

    filtro.id_concepto = {
        operador: '!=',//muestro todos conceptos excepto el actual de concepto que se edita o ve 
        valor: objConcepto.id_concepto
    } 
    
    */

    objFindParamsPedidoSm.filtro = filtro;//aunque es vacio, lo añado para evitar errores

    let objDataPedidosSmFinded;

    if(find_by == 'words'){//buscar pedidos por palabras introducidas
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
    
        objFilterParamsPedido.words_input = words_input;
        objFilterParamsPedido.modo = modo;
        objFilterParamsPedido.buscar_en = buscar_en;
        objFilterParamsPedido.findedRows = 0;//por defecto '0' luego lo actualizo si hay coincidencias

        objDataPedidosSmFinded = await getDataPedidosFromBdByFind(objFindParamsPedidoSm);
    }


    if(find_by == 'filter_params'){//buscar pedidos por parametros de filtro introducidos
            
        objFilterParamsPedido.words_input = words_input;
        objFilterParamsPedido.modo = modo;
        objFilterParamsPedido.buscar_en = buscar_en;
        objFilterParamsPedido.findedRows = 0;//por defecto '0' luego lo actualizo si hay coincidencias

        objDataPedidosSmFinded = await getDataPedidosFromBdByFind(objFilterParamsPedido);
    }


    if(find_by == 'all'){//buscar todos pedidos
        eid_inpt_find_pedido.value = '';//reset

        objFindParamsPedidoSm.words_input = '';
        objFindParamsPedidoSm.modo = modo;
        objFindParamsPedidoSm.buscar_en = buscar_en;
        objFindParamsPedidoSm.findedRows = 0;//por defecto '0' luego lo actualizo si hay coincidencias
        
        objDataPedidosSmFinded = await getDataPedidosAllFromBd();
    }

    console.log('objDataPedidosSmFinded: ', objDataPedidosSmFinded);
    
    const hay_coincidencias = (esObjeto(objDataPedidosSmFinded) && objDataPedidosSmFinded.arr_data?.length > 0);//true o false
    
    //si no hay nada...
    if(!hay_coincidencias){
        console.log('no hay coincidencias...');
        //eid_sp_icon_filtro.classList.remove('d-none');//oculto el boton de filtro ya que no hay nada para filtrar
        
        objFindParamsPedidoSm.findedRows = 0;

        eid_regs_filtered_pedido.classList.remove('d-none');
        eid_regs_filtered_pedido.innerHTML = `
            <p class="prim">
                No se han encontrado resultados para "<b>${words_input_trimed}</b>" con los criterios de búsqueda seleccionados.
            </p>
        `;
    }

    //si hay pedidos...
    if(hay_coincidencias){
        console.log('hay coincidencias...'); 
        
        objFindParamsPedidoSm.findedRows = objDataPedidosSmFinded.arr_data.length;
                
        //Resultado de búsqueda
        eid_regs_filtered_pedido.classList.remove('d-none');
        eid_regs_filtered_pedido.innerHTML = `
            <div class="wr_block_find_head">
                <div class="wr_num_regs">
                    <div class="title_regs_finded">Registros encontrados: </div>
                    <div class="num_regs_finded">${objDataPedidosSmFinded.arr_data.length}</div>
                    <div class="wr_close_item" onclick="closeDivBySelector('#regs_filtered_pedido')">
                        <span class="close">✕</span>
                    </div>
                </div>
            </div>
            <div class="wr_block_find_body">
                <!-- aki los divs de pedidos -->
            </div>
        `;

        //Recorrer el array de pedidos encontrados y crear divs para cada uno
        objDataPedidosSmFinded.arr_data.forEach((el,i,arr) => {


            const diaSemana_val = convertirToTitleCase(getDiaSemana(el.fecha_pedido));
            const fecha_pedido_val = fechaMySQLLocal('fecha_hora_corta', el.fecha_pedido);
            
            const fecha_bd = fechaMySQLLocal('solo_fecha', el.fecha_pedido);
            const fecha_val = convertirFecha(fecha_bd, 'ver','.');//de '2026-10-18' a '18.10.2026'
            const hora_val = fechaMySQLLocal('solo_hora_corta', el.fecha_pedido);
    
            const a_nombre_val = (el.a_nombre) ? escaparHTML(el.a_nombre) : '--';//almacen.nombre
            const nombre_val = (el.nombre) ? escaparHTML(el.nombre) : '';//cliente.nombre
            const telefono_val = (el.telefono) ? escaparHTML(el.telefono) : '';//cliente.nombre

            let nombre_telefono_html = '';
            if(el.nombre && el.telefono){
                nombre_telefono_html = `
                    <div class="da_nombre">${nombre_val}</div>
                    <div class="da_tel">(${telefono_val})</div>
                `;
            }else if(el.nombre) {
                nombre_telefono_html = `<div class="da_nombre">${nombre_val}</div>`;
            }else if(el.telefono){
                nombre_telefono_html = `<div class="da_tel">${telefono_val}</div>`;
            }else{
                nombre_telefono_html = `(nombre y telefono no asignados)`;
            }
            
            const total_val = (el.total) ? escaparHTML(el.total) : '';
            const total_text = (el.total) ? `${formatoImporte(total_val)} €` : '--';
            
            const total_pagado_val = (el.total_pagado) ? escaparHTML(el.total_pagado) : '';
            const total_pagado_text = (el.total_pagado) ? `${formatoImporte(total_pagado_val)} €` : '--';
    
            const cl_d_total_pagado = (total_pagado_val > 0) ? '' : 'd-none';
            const cl_da_total_pagado = (total_pagado_val > 0) ? 'da_total_pagado' : '';

            
            const d_pedido = document.createElement('div');
            d_pedido.className = 'd_pedido d_art';
            d_pedido.dataset.id_pedido = el.id_pedido;
            d_pedido.dataset.tipo_art = 'pedido';
            d_pedido.innerHTML = `
                <div class="datos_art_outer">
                    <div class="fwp datos_pedido datos_art">
                        <div class="wr_id_nombre">
                            <div class="da_nombre">Pedido:</div>
                            <div class="da_id">${el.id_pedido}</div>
                            <div class="da_diasem">${diaSemana_val}</div>
                            <div class="da_fecha">${fecha_val}</div>
                            <div class="da_hora">${hora_val}</div>
                        </div>
                        <div class="wr_id_nombre">
                            <div class="da_nombre">Almacén:</div>
                            <div class="da_id">${el.id_almacen}</div>
                            <div class="da_almacen">${a_nombre_val}</div>
                        </div>
                        <div class="wr_id_nombre">
                            <div class="da_nombre">Cliente:</div>
                            <div class="da_id">${el.id_cliente}</div>
                            <div class="wr_nombre_tel">
                                ${nombre_telefono_html}
                            </div>
                        </div>
                        <div class="bl_totales">
                            <div class="bl_totales_inner">
                                <div class="row_tot d_total">
                                    <span>Total:</span> 
                                    <span class="sp_total">${total_text}</span>
                                </div>
                                <div class="row_tot d_total_pagado ${cl_d_total_pagado}">
                                    <span>Total pagado:</span> 
                                    <span class="${cl_da_total_pagado}">${total_pagado_text}</span>
                                </div>
                            </div>
                        </div>
                    </div>               
                </div>               
            `;

            //click en div
            d_pedido.onclick = async (e) => {

                console.log('element clicked: ', e.currentTarget);
                console.log('el:', el);

                const d_pedido_clicked = e.target.closest('.d_art');
                console.log('d_pedido_clicked:', d_pedido_clicked);

                input_id_pedido.value = el.id_pedido;//es input_id_pedido que se pasa como parametro

                //actualizo objeto de pedido con los datos del pedido seleccionado
                id_pedido = el.id_pedido;//importante
                objPedido = await getDataPedidoFromBd(id_pedido);//IMPORTANTE para cojer todos los datos necesarios
                console.log('objPedido: ', objPedido);

                const wr_saldo_pedido = document.getElementById('wr_saldo_pedido');
                const eid_datos_pedido_finded = document.getElementById('datos_pedido_finded');

                calcularTotal();

                if(wr_saldo_pedido){
                    //muestro el block de saldo pedido ya que el pedido ha sido seleccionado
                    wr_saldo_pedido.classList.remove('d-none')
                }
                
                if(eid_datos_pedido_finded){
                    pintDatosPedidoFinded(eid_datos_pedido_finded, objPedido, input_id_pedido);

                    eid_regs_filtered_pedido.classList.add('d-none');
                    
                    console.log('div clicked. cierro modal2');
                    referencia_modal.cerrarModal2();
                }
            }

            eid_regs_filtered_pedido.querySelector('.wr_block_find_body').append(d_pedido);
        });        
        
    }

    //await update_objFindParamsPedido();

    console.timeEnd('time_filtrarPedidos');
}